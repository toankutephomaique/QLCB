@extends('layouts.app')

@section('title', 'Lời nói đầu')

@push('styles')
    <style>
        /* Main Header */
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

        /* Content Card */
        .content-card {
            background: var(--bg-card);
            border-radius: var(--radius-xl);
            box-shadow: var(--shadow-soft);
            padding: 40px;
            margin-bottom: 24px;
        }

        .content-section {
            margin-bottom: 32px;
        }

        .content-section:last-child {
            margin-bottom: 0;
        }

        .section-title {
            font-size: 24px;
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
            text-align: justify;
        }

        .section-content p {
            margin-bottom: 16px;
        }

        .section-content p:last-child {
            margin-bottom: 0;
        }

        .highlight-box {
            background: #f0f9ff;
            border-left: 4px solid var(--primary);
            padding: 20px;
            margin: 24px 0;
            border-radius: 8px;
        }

        /* .highlight-box p {
            margin: 0;
            font-style: italic;
            color: #1e40af;
        } */

        blockquote {
            font-style: italic;
            color: #1e40af;
            background: #f0f9ff;
            border-left: 4px solid #2563eb;
            padding: 20px;
            margin: 24px 0;
            border-radius: 8px;
        }

        /* Edit Button */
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

        /* Responsive */
        @media (max-width: 768px) {
            .content-card {
                padding: 24px;
            }

            .page-title {
                font-size: 24px;
            }
        }
    </style>
@endpush

@section('content')
    <div class="main-header">
        <div class="breadcrumb">
            <a href="{{ route('home') }}">Tổng quan</a>&nbsp;/&nbsp;Lời nói đầu
        </div>
        <h1 class="page-title">Lời nói đầu</h1>
        <p class="page-subtitle">Đội Sát hạch, cấp GPLX CGĐB - Phòng CSGT Công an tỉnh Quảng Ninh</p>
    </div>

    <div class="content-card">
        {!! $content !!}
    </div>

    @auth
        @if(auth()->user()->isAdmin())
            <!-- Edit Button (chỉ hiện với Admin) -->
            <a href="{{ route('overview.config.introduction') }}" class="edit-btn" title="Chỉnh sửa nội dung">
                <i class="fa-solid fa-pen-to-square"></i>
            </a>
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