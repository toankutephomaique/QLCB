@extends('layouts.app')

@section('title', 'Lịch sử hình thành')

@push('styles')
    <style>
        /* MAIN HEADER */
        .main-header {
            margin-bottom: 24px;
        }

        .breadcrumb {
            font-size: 14px;
            color: var(--text-sub);
            margin-bottom: 8px;
        }

        .breadcrumb a {
            color: var(--primary);
            text-decoration: none;
        }

        .breadcrumb a:hover {
            text-decoration: underline;
        }

        .page-title {
            font-size: 32px;
            font-weight: 700;
            color: var(--text-main);
            margin-bottom: 8px;
        }

        .page-subtitle {
            font-size: 16px;
            color: var(--text-sub);
        }

        /* TABS */
        .tabs-container {
            background: var(--bg-card);
            border-radius: var(--radius-xl);
            box-shadow: var(--shadow-soft);
            padding: 24px;
            margin-bottom: 24px;
        }

        .tabs-header {
            display: flex;
            gap: 16px;
            border-bottom: 2px solid var(--border-soft);
            margin-bottom: 24px;
        }

        .tab-btn {
            padding: 12px 24px;
            background: none;
            border: none;
            border-bottom: 3px solid transparent;
            color: var(--text-sub);
            font-size: 15px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
            top: 2px;
        }

        .tab-btn:hover {
            color: var(--primary);
        }

        .tab-btn.active {
            color: var(--primary);
            border-bottom-color: var(--primary);
        }

        .tab-content {
            display: none;
        }

        .tab-content.active {
            display: block;
        }

        /* TIMELINE */
        .timeline {
            position: relative;
            padding-left: 40px;
        }

        .timeline::before {
            content: '';
            position: absolute;
            left: 12px;
            top: 0;
            bottom: 0;
            width: 2px;
            background: linear-gradient(to bottom, var(--primary), var(--primary-soft));
        }

        .timeline-item {
            position: relative;
            margin-bottom: 32px;
        }

        .timeline-item::before {
            content: '';
            position: absolute;
            left: -32px;
            top: 6px;
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: var(--primary);
            border: 3px solid var(--bg-card);
            box-shadow: 0 0 0 3px var(--primary-soft);
        }

        .timeline-year {
            font-size: 18px;
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 8px;
        }

        .timeline-content {
            font-size: 15px;
            line-height: 1.8;
            color: var(--text-main);
        }

        .timeline-content p {
            margin-bottom: 12px;
        }

        .timeline-content p:last-child {
            margin-bottom: 0;
        }

        /* CONTENT CARD */
        .content-card {
            background: var(--bg-card);
            border-radius: var(--radius-xl);
            box-shadow: var(--shadow-soft);
            padding: 32px;
        }

        .section-title {
            font-size: 20px;
            font-weight: 600;
            color: var(--text-main);
            margin-bottom: 16px;
            padding-bottom: 12px;
            border-bottom: 2px solid var(--primary);
        }

        .section-content {
            font-size: 15px;
            line-height: 1.8;
            color: var(--text-main);
        }

        .section-content p {
            margin-bottom: 16px;
        }

        .section-content ul {
            margin-left: 20px;
            margin-bottom: 16px;
        }

        .section-content li {
            margin-bottom: 8px;
        }

        /* EDIT BUTTON */
        .edit-btn {
            position: fixed;
            bottom: 32px;
            right: 32px;
            width: 56px;
            height: 56px;
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 50%;
            font-size: 24px;
            cursor: pointer;
            box-shadow: 0 8px 25px rgba(37, 99, 235, 0.3);
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
        }

        .edit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 35px rgba(37, 99, 235, 0.4);
            text-decoration: none;
            color: white;
        }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
                transition: transform 0.3s ease;
            }
            
            .sidebar.open {
                transform: translateX(0);
            }
            
            .main-content {
                margin-left: 0;
            }

            .tabs-container {
                padding: 16px;
            }

            .tabs-header {
                overflow-x: auto;
            }

            .timeline {
                padding-left: 30px;
            }
        }
    </style>
@endpush

@section('content')
    <div class="main-header">
        <div class="breadcrumb">
            <a href="{{ route('home') }}">Tổng quan</a>&nbsp;/&nbsp;Lịch sử hình thành
        </div>
        <h1 class="page-title">Lịch sử hình thành</h1>
        <p class="page-subtitle">Quá trình hình thành và phát triển của Đội</p>
    </div>

    <!-- TABS -->
    <div class="tabs-container">
        <div class="tabs-header">
            <button class="tab-btn active" onclick="switchTab('team')">
                <i class="fa-solid fa-scroll" style="color: #8b5cf6;"></i> Đội Sát hạch, cấp GPLX CGĐB
            </button>
            <button class="tab-btn" onclick="switchTab('party')">
                <i class="fa-solid fa-flag" style="color: #ef4444;"></i> Chi bộ Đội Sát hạch
            </button>
        </div>

        <!-- TAB: ĐỘI SÁT HẠCH -->
        <div id="teamTab" class="tab-content active">
            @php
                // Tách phần timeline từ content
                $content = $content ?? '';
                $timelineStart = strpos($content, '<div class="timeline">');
                $partyCardStart = strpos($content, '<div class="content-card">');
                
                if ($timelineStart !== false && $partyCardStart !== false) {
                    $timelineContent = substr($content, $timelineStart, $partyCardStart - $timelineStart);
                } elseif ($timelineStart !== false) {
                    $timelineContent = substr($content, $timelineStart);
                } else {
                    $timelineContent = '<div class="timeline"><div class="timeline-item"><div class="timeline-year">Chưa có dữ liệu</div><div class="timeline-content"><p>Dữ liệu timeline đang được cập nhật...</p></div></div></div>';
                }
            @endphp
            {!! $timelineContent !!}
        </div>

        <!-- TAB: CHI BỘ -->
        <div id="partyTab" class="tab-content">
            @php
                // Tách phần chi bộ từ content
                if ($partyCardStart !== false) {
                    $partyContent = substr($content, $partyCardStart);
                } else {
                    $partyContent = '<div class="content-card"><h3 class="section-title">Chi bộ Đội Sát hạch, cấp GPLX CGĐB</h3><div class="section-content"><p>Dữ liệu chi bộ đang được cập nhật...</p></div></div>';
                }
            @endphp
            {!! $partyContent !!}
        </div>
    </div>

    @auth
        @if(auth()->user()->isAdmin())
            <!-- Edit Button (chỉ hiện với Admin) -->
            <a href="{{ route('overview.config.history') }}" class="edit-btn" title="Chỉnh sửa nội dung">
                <i class="fa-solid fa-pen-to-square"></i>
            </a>
        @endif
    @endauth
@endsection

@push('scripts')
    <script>
        // Switch tabs
        function switchTab(tabName) {
            // Remove active class from all tabs
            document.querySelectorAll('.tab-btn').forEach(btn => btn.classList.remove('active'));
            document.querySelectorAll('.tab-content').forEach(content => content.classList.remove('active'));

            // Add active class to selected tab
            if (tabName === 'team') {
                document.querySelector('.tab-btn:nth-child(1)').classList.add('active');
                document.getElementById('teamTab').classList.add('active');
            } else if (tabName === 'party') {
                document.querySelector('.tab-btn:nth-child(2)').classList.add('active');
                document.getElementById('partyTab').classList.add('active');
            }
        }
    </script>
@endpush