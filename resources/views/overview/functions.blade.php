@extends('layouts.app')

@section('title', 'Chức năng, nhiệm vụ')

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

        /* CONTENT CARDS */
        .content-card {
            background: var(--bg-card);
            border-radius: var(--radius-xl);
            box-shadow: var(--shadow-soft);
            padding: 32px;
            margin-bottom: 24px;
        }

        .section-title {
            font-size: 22px;
            font-weight: 600;
            color: var(--text-main);
            margin-bottom: 20px;
            padding-bottom: 12px;
            border-bottom: 3px solid var(--primary);
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .section-icon {
            font-size: 28px;
        }

        .section-content {
            font-size: 15px;
            line-height: 1.8;
            color: var(--text-main);
        }

        .section-content p {
            margin-bottom: 16px;
        }

        .section-content ul, .section-content ol {
            margin: 16px 0;
            padding-left: 24px;
        }

        .section-content li {
            margin-bottom: 12px;
            line-height: 1.7;
        }

        .section-content li strong {
            color: var(--primary);
        }

        /* STATS GRID */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin: 24px 0;
        }

        .stat-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 24px;
            border-radius: 16px;
            text-align: center;
        }

        .stat-icon {
            font-size: 40px;
            margin-bottom: 12px;
        }

        .stat-label {
            font-size: 14px;
            opacity: 0.9;
            margin-bottom: 8px;
        }

        .stat-value {
            font-size: 28px;
            font-weight: 700;
        }

        /* HIGHLIGHT BOX */
        .highlight-box {
            background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%);
            border-left: 4px solid var(--primary);
            padding: 24px;
            margin: 24px 0;
            border-radius: 12px;
        }

        .highlight-box h4 {
            color: var(--primary);
            margin-bottom: 12px;
            font-size: 18px;
        }

        .highlight-box p {
            margin: 0;
            font-style: italic;
            color: #1e40af;
            line-height: 1.7;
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
            z-index: 100;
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
            .content-card {
                padding: 24px;
            }

            .page-title {
                font-size: 24px;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
@endpush

@section('content')
    <div class="main-header">
        <div class="breadcrumb">
            <a href="{{ route('home') }}">Tổng quan</a>&nbsp;/&nbsp;Chức năng, nhiệm vụ
        </div>
        <h1 class="page-title">Chức năng, nhiệm vụ</h1>
        <p class="page-subtitle">Đội Sát hạch, cấp GPLX CGĐB - Phòng CSGT Công an tỉnh Quảng Ninh</p>
    </div>

    <!-- STATS -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon"><i class="fa-solid fa-users"></i></div>
            <div class="stat-label">Tổng số CBCS</div>
            <div class="stat-value">14</div>
        </div>
        <div class="stat-card">
            <div class="stat-icon"><i class="fa-solid fa-clipboard-list"></i></div>
            <div class="stat-label">Sát hạch/tháng</div>
            <div class="stat-value">~500</div>
        </div>
        <div class="stat-card">
            <div class="stat-icon"><i class="fa-solid fa-trophy"></i></div>
            <div class="stat-label">Năm hoạt động</div>
            <div class="stat-value">15+</div>
        </div>
    </div>

    {!! $content !!}

    @auth
        @if(auth()->user()->isAdmin())
            <!-- Edit Button (chỉ hiện với Admin) -->
            <a href="{{ route('overview.config.functions') }}" class="edit-btn" title="Chỉnh sửa nội dung"><i class="fa-solid fa-pen-to-square"></i></a>
        @endif
    @endauth
@endsection

@push('scripts')
    <script>
        // Chỉnh sửa nội dung
        // function editContent() {
        //     alert('Chức năng chỉnh sửa nội dung đang được phát triển!');
        // }
    </script>
@endpush