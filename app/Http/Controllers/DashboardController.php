<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Officer;
use App\Models\Position;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Log;

class DashboardController extends Controller
{
    /**
     * Hiển thị dashboard cho admin
     */
    public function index()
    {
        $departments = Department::pluck('name', 'id')->toArray();

        // Ví dụ: phòng ban hiện tại (sau này đổi bằng request)
        $departmentId = request('department_id');

        // Base query: trang_thai = 'dang_cong_tac' và loại trừ Serve cuối là 'nghi_huu' hoặc 'da_chuyen'
        $officersQuery = Officer::query()
            ->with('serves')  // Load serves relationship để check status
            ->whereNotIn('chuc_danh_id', [1, 2])
            ->where('trang_thai', 'dang_cong_tac');

        if ($departmentId) {
            $officersQuery->where('department_id', $departmentId);
        }

        // Filter officers: loại bỏ những có Serve cuối cùng là 'nghi_huu' hoặc 'da_chuyen'
        $validOfficers = $officersQuery->get()->filter(fn($officer) => !$officer->hasInactiveLatestServe());

        // Lấy officer đội trưởng (root) với đầy đủ relationships
        $roots = Officer::with([
            'position',
            'serves',
            'activeSubordinates' => function ($q) {
                $q->with('serves', 'position');
            },
            'activeSubordinates.activeSubordinates' => function ($q) {
                $q->with('serves', 'position');
            },
        ])
            ->where('trang_thai', 'dang_cong_tac')
            ->whereHas('position', function ($query) {
                $query->where('cap', 'doi_truong');
            })->first();

        // Build tree với filter Serve status
        $tree = $roots && !$roots->hasInactiveLatestServe()
            ? $this->buildPositionTree($roots)
            : null;

        // ========================================
        // ✅ PHASE 3: Calculate stats from tree (accurate)
        // ========================================
        if (!empty($tree)) {
            $stats = $this->calculateStatsFromTree($tree);
            $doiTruongCount = $stats['doi_truong'];
            $phoDoiTruongCount = $stats['pho_doi_truong'];
            $canBoCount = $stats['can_bo'];
            $totalOfficers = $stats['total'];
        } else {
            $doiTruongCount = 0;
            $phoDoiTruongCount = 0;
            $canBoCount = 0;
            $totalOfficers = 0;
        }

        // ======= BỔ SUNG DANH SÁCH OFFICER THEO CẤP =======
        $doiTruongList = Officer::where('trang_thai', 'dang_cong_tac')
            ->whereHas('position', function($q) { $q->where('cap', 'doi_truong'); })
            ->with('position')
            ->get();

        $phoDoiTruongList = Officer::where('trang_thai', 'dang_cong_tac')
            ->whereHas('position', function($q) { $q->where('cap', 'pho_doi_truong'); })
            ->with('position')
            ->get();

        $truongPhongList = Officer::where('trang_thai', 'dang_cong_tac')
            ->whereHas('position', function($q) { $q->where('cap', 'truong_phong'); })
            ->with('position')
            ->get();

        $phoTruongPhongList = Officer::where('trang_thai', 'dang_cong_tac')
            ->whereHas('position', function($q) { $q->where('cap', 'pho_phong'); })
            ->with('position')
            ->get();

        $canBoList = Officer::where('trang_thai', 'dang_cong_tac')
            ->whereHas('position', function($q) { $q->where('cap', 'can_bo'); })
            ->with('position')
            ->get();

        return view('dashboard.index', compact(
            'departments', 'tree', 'totalOfficers', 'doiTruongCount', 'phoDoiTruongCount', 'canBoCount',
            'doiTruongList', 'phoDoiTruongList', 'truongPhongList', 'phoTruongPhongList', 'canBoList'
        ));
    }

    /**
     * Build sơ đồ tổ chức từ officer và các cấp dưới
     * activeSubordinates đã filter trang_thai = 'dang_cong_tac' nên không cần filter thêm
     */
    public function buildPositionTree(Officer $officer)
    {
        // activeSubordinates đã filter trang_thai = 'dang_cong_tac' rồi
        $validSubordinates = $officer->activeSubordinates->values();

        return [
            'id' => $officer->id,
            'name' => $officer->ho_ten,
            'position' => $officer->position->ten_chuc_danh,
            'position_cap' => $officer->position->cap,  // ✅ Thêm để track loại position
            'rank' => $officer->cap_bac,
            'avatar' => $officer->anh_dai_dien,
            'children' => $validSubordinates->map(
                fn($child) => $this->buildPositionTree($child)
            )->values(),
        ];
    }

    /**
     * ✅ PHASE 3: Calculate stats từ org tree
     * Ensures accuracy bằng cách count từ tree thực tế
     * @param array $tree
     * @return array
     */
    public function calculateStatsFromTree($tree)
    {
        $stats = [
            'doi_truong' => 0,
            'pho_doi_truong' => 0,
            'can_bo' => 0,
            'total' => 0,
        ];

        $this->recursiveCountTree($tree, $stats);
        return $stats;
    }

    /**
     * ✅ PHASE 3: Recursive helper để count từ tree
     * @param array $node
     * @param array &$stats
     * @return void
     */
    private function recursiveCountTree($node, &$stats)
    {
        $stats['total']++;

        switch ($node['position_cap'] ?? null) {
            case 'doi_truong':
                $stats['doi_truong']++;
                break;

            case 'pho_doi_truong':
                $stats['pho_doi_truong']++;
                break;

            default:
                $stats['can_bo']++;
                break;
        }

        foreach ($node['children'] ?? [] as $child) {
            $this->recursiveCountTree($child, $stats);
        }
    }
}
