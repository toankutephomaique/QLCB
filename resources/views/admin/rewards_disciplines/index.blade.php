@extends('layouts.app')

@section('title', 'Danh sách Khen thưởng - Kỷ luật')

@push('styles')
    <style>
        .rd-container {
            padding: 24px;
        }

        .rd-page-header {
            background: linear-gradient(135deg, #2563eb 0%, #4f46e5 100%);
            color: white;
            padding: 24px 32px;
            border-radius: 16px;
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 4px 15px rgba(37, 99, 235, 0.3);
        }

        .rd-page-header h1 {
            font-size: 22px;
            font-weight: 700;
            margin: 0;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .rd-header-tabs {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-top: 12px;
        }

        .rd-year-label {
            color: rgba(255,255,255,0.8);
            font-size: 14px;
            font-weight: 500;
        }

        .rd-year-select {
            background: rgba(255, 255, 255, 0.15);
            border: 1px solid rgba(255, 255, 255, 0.3);
            color: white;
            padding: 8px 16px;
            padding-right: 36px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            appearance: none;
            -webkit-appearance: none;
            -moz-appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='white' viewBox='0 0 24 24'%3E%3Cpath d='M7 10l5 5 5-5z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 10px center;
            background-size: 18px;
            min-width: 100px;
        }

        .rd-year-select:hover {
            background-color: rgba(255, 255, 255, 0.25);
        }

        .rd-year-select:focus {
            outline: none;
            border-color: rgba(255, 255, 255, 0.5);
            box-shadow: 0 0 0 3px rgba(255, 255, 255, 0.1);
        }

        .rd-year-select option {
            background: #2563eb;
            color: white;
        }

        .rd-logo {
            width: 50px;
            height: 50px;
            object-fit: contain;
            filter: brightness(0) invert(1);
            opacity: 0.9;
        }

        /* Main Card */
        .rd-main-card {
            background: white;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            overflow: hidden;
        }

        .rd-card-body {
            display: flex;
            min-height: 720px;
        }

        @media (max-width: 991px) {
            .rd-card-body {
                flex-direction: column;
            }
        }

        /* Columns */
        .rd-column {
            flex: 1;
            padding: 24px;
            display: flex;
            flex-direction: column;
        }

        .rd-column:first-child {
            border-right: 1px solid #f3f4f6;
        }

        @media (max-width: 991px) {
            .rd-column:first-child {
                border-right: none;
                border-bottom: 1px solid #f3f4f6;
            }
        }

        .rd-col-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 20px;
            flex-wrap: wrap;
            gap: 12px;
        }

        .rd-col-title {
            font-size: 16px;
            font-weight: 700;
            text-transform: uppercase;
            color: var(--primary);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .rd-col-title.discipline {
            color: #374151;
        }

        .rd-col-year {
            color: var(--primary);
            font-weight: 600;
        }

        /* Year Filter */
        .rd-year-filters {
            display: flex;
            gap: 6px;
            flex-wrap: wrap;
        }

        .rd-year-btn {
            padding: 5px 14px;
            font-size: 13px;
            font-weight: 500;
            border: 1px solid #e5e7eb;
            color: #6b7280;
            background: #f9fafb;
            border-radius: 6px;
            cursor: pointer;
            transition: all 0.2s;
            text-decoration: none;
        }

        .rd-year-btn:hover {
            background: #f3f4f6;
            color: #374151;
            border-color: #d1d5db;
        }

        .rd-year-btn.active {
            background: var(--primary);
            color: white;
            border-color: var(--primary);
        }

        .rd-action-link {
            font-size: 13px;
            font-weight: 600;
            color: var(--primary);
            text-decoration: none;
            text-transform: uppercase;
        }

        .rd-action-link:hover {
            text-decoration: underline;
        }

        /* List */
        .rd-list {
            display: flex;
            flex-direction: column;
            gap: 12px;
            flex: 1;
            overflow-y: auto;
            max-height: 450px;
            padding-right: 8px;
        }

        .rd-list::-webkit-scrollbar {
            width: 5px;
        }

        .rd-list::-webkit-scrollbar-track {
            background: #f1f5f9;
            border-radius: 3px;
        }

        .rd-list::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 3px;
        }

        .rd-list-item {
            display: flex;
            align-items: center;
            background: #ffffff;
            border: 1px solid #f3f4f6;
            border-radius: 10px;
            padding: 14px 16px;
            transition: all 0.2s ease;
            cursor: pointer;
        }

        .rd-list-item:hover {
            background: var(--primary-soft);
            border-color: var(--primary);
            transform: translateX(4px);
        }

        .rd-item-icon {
            width: 36px;
            height: 36px;
            border-radius: 8px;
            background: var(--primary-soft);
            color: var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 14px;
            flex-shrink: 0;
            font-size: 14px;
        }

        .rd-item-icon.violation {
            background: #fee2e2;
            color: #dc2626;
        }

        .rd-item-content {
            flex: 1;
            min-width: 0;
        }

        .rd-item-title {
            font-size: 14px;
            font-weight: 600;
            color: #1f2937;
            margin-bottom: 3px;
            display: flex;
            align-items: center;
            gap: 6px;
            flex-wrap: wrap;
        }

        .rd-item-position {
            font-weight: 400;
            color: #6b7280;
            font-size: 13px;
        }

        .rd-item-desc {
            font-size: 13px;
            color: #6b7280;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .rd-item-arrow {
            margin-left: 12px;
            color: #d1d5db;
            font-size: 12px;
        }

        .rd-empty {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #9ca3af;
            font-style: italic;
            text-align: center;
            padding: 40px 20px;
        }

        /* Footer */
        .rd-card-footer {
            background: #f9fafb;
            padding: 12px 24px;
            font-size: 12px;
            color: #6b7280;
            border-top: 1px solid #f3f4f6;
        }
    </style>
@endpush

@section('content')
    <div class="rd-container">

        <div class="rd-page-header">
            <div>
                <h1>Danh sách Khen thưởng, Kỷ luật</h1>
                <div class="rd-header-tabs">
                    <span class="rd-year-label">Chọn năm:</span>
                    <select class="rd-year-select" onchange="window.location.href=this.value">
                        @foreach($years as $y)
                            <option value="{{ route('admin.rewards-disciplines.index', ['year' => $y]) }}" 
                                {{ $selectedYear == $y ? 'selected' : '' }}>
                                {{ $y }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        <div class="rd-main-card">
            <div class="rd-card-body">

                <!-- Rewards Column -->
                <div class="rd-column">
                    <div class="rd-col-header">
                        <div class="rd-col-title">
                            Khen thưởng
                        </div>
                    </div>

                    <div class="rd-list">
                        @forelse($achievements as $item)
                            <div class="rd-list-item" @if($item->document_reference)
                            onclick="window.open('{{ asset($item->document_reference) }}', '_blank')" @endif>
                                <div class="rd-item-icon">
                                    <i class="fas fa-award"></i>
                                </div>
                                <div class="rd-item-content">
                                    <div class="rd-item-title">
                                        {{ $item->officer->ho_ten ?? 'Không xác định' }}
                                        @if($item->officer && $item->officer->position)
                                            <span class="rd-item-position">({{ $item->officer->position->ten_chuc_danh }})</span>
                                        @endif
                                    </div>
                                    <div class="rd-item-desc">{{ $item->description }}</div>
                                </div>
                                <div class="rd-item-arrow">
                                    <i class="fas fa-chevron-right"></i>
                                </div>
                            </div>
                        @empty
                            <div class="rd-empty">
                                Không có dữ liệu khen thưởng năm {{ $selectedYear }}
                            </div>
                        @endforelse
                    </div>
                </div>

                <!-- Disciplines Column -->
                <div class="rd-column">
                    <div class="rd-col-header">
                        <div class="rd-col-title discipline">
                            Kỷ luật
                        </div>
                    </div>

                    <div class="rd-list">
                        @forelse($violations as $item)
                            <div class="rd-list-item" @if($item->document_reference)
                            onclick="window.open('{{ asset($item->document_reference) }}', '_blank')" @endif>
                                <div class="rd-item-icon violation">
                                    <i class="fas fa-exclamation-triangle"></i>
                                </div>
                                <div class="rd-item-content">
                                    <div class="rd-item-title">
                                        {{ $item->officer->ho_ten ?? 'Không xác định' }}
                                        @if($item->officer && $item->officer->position)
                                            <span class="rd-item-position">({{ $item->officer->position->ten_chuc_danh }})</span>
                                        @endif
                                    </div>
                                    <div class="rd-item-desc">{{ $item->description }}</div>
                                </div>
                                <div class="rd-item-arrow">
                                    <i class="fas fa-chevron-right"></i>
                                </div>
                            </div>
                        @empty
                            <div class="rd-empty">
                                Không có dữ liệu kỷ luật năm {{ $selectedYear }}
                            </div>
                        @endforelse
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection