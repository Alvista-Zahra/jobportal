@extends('layouts.app')

@section('content')
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lowongan Pekerjaan</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    
    <style>
        body {
            background-color: #f5f5f5;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
        }

        .job-list {
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
        }

        .job-item {
            padding: 1.25rem 1.5rem;
            transition: background-color 0.2s ease;
            border-bottom: 1px solid #e9ecef;
        }

        .job-item:hover {
            background-color: #f8f9fa !important;
        }

        .job-item:last-child {
            border-bottom: none !important;
        }

        .company-logo {
            flex-shrink: 0;
        }

        .logo-circle {
            width: 48px;
            height: 48px;
            border-radius: 8px;
            font-size: 1.25rem;
        }

        .logo-circle-large {
            width: 100px;
            height: 100px;
            border-radius: 12px;
        }

        .job-title {
            font-size: 1rem;
            color: #000;
            margin-bottom: 0.25rem;
        }

        .company-name {
            font-size: 0.9rem;
            margin-bottom: 0.5rem;
        }

        .job-meta {
            font-size: 0.85rem;
        }

        .job-meta i {
            font-size: 0.75rem;
        }

        .btn-group-sm .btn {
            padding: 0.25rem 0.5rem;
            font-size: 0.875rem;
        }

        .icon-box {
            width: 40px;
            height: 40px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .modal-content {
            border-radius: 12px;
            border: none;
        }

        .detail-info {
            background: #f8f9fa;
            padding: 1.5rem;
            border-radius: 8px;
        }

        @media (max-width: 576px) {
            .job-item {
                padding: 1rem;
            }
            
            .job-meta {
                flex-direction: column;
                gap: 0.5rem !important;
            }
            
            .d-flex.justify-content-between {
                flex-direction: column;
                align-items: flex-start !important;
                gap: 0.75rem;
            }
            
            .btn-group {
                width: 100%;
            }
            
            .btn-group .btn {
                flex: 1;
            }
        }
    </style>
</head>
<body>
    <div class="container py-4">
        <!-- Header Section -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="fw-bold mb-1">Daftar Lowongan Pekerjaan</h3>
                <p class="text-muted small mb-0">{{ $jobs->count() }} lowongan tersedia</p>
            </div>
            <a href="{{ route('jobs.create') }}" class="btn btn-primary btn-sm">
                <i class="bi bi-plus-lg"></i> Tambah
            </a>
        </div>

        @if($jobs->isEmpty())
            <!-- Empty State -->
            <div class="text-center py-5">
                <i class="bi bi-inbox display-4 text-muted mb-3"></i>
                <h5 class="text-muted">Belum ada lowongan</h5>
                <p class="text-muted small">Klik tombol Tambah untuk membuat lowongan baru</p>
            </div>
        @else
            <!-- Job List -->
            <div class="job-list">
                @foreach($jobs as $job)
                <div class="job-item">
                    <div class="d-flex align-items-start">
                        <!-- Company Logo/Icon -->
                        <div class="company-logo me-3">
                            <div class="logo-circle bg-light d-flex align-items-center justify-content-center">
                                <span class="fw-bold text-primary">{{ strtoupper(substr($job->company, 0, 1)) }}</span>
                            </div>
                        </div>
                        
                        <!-- Job Info -->
                        <div class="flex-grow-1">
                            <h6 class="job-title fw-semibold mb-1">{{ $job->title }}</h6>
                            <p class="company-name text-dark mb-2">{{ $job->company }}</p>
                            
                            <div class="job-meta d-flex flex-wrap gap-3 mb-2">
                                <span class="text-muted small">
                                    <i class="bi bi-geo-alt"></i> {{ $job->location }}
                                </span>
                                <span class="text-success small fw-semibold">
                                    <i class="bi bi-currency-dollar"></i> {{ $job->salary }}
                                </span>
                                @if($job->job_type)
                                <span class="badge bg-primary small">{{ $job->job_type }}</span>
                                @endif
                            </div>
                            
                            <div class="d-flex justify-content-between align-items-center">
                                <small class="text-muted">
                                    <i class="bi bi-clock"></i> Diposting baru-baru ini
                                </small>
                                
                                <!-- Action Buttons -->
                                <div class="btn-group btn-group-sm">
                                    <button class="btn btn-outline-secondary btn-sm" data-bs-toggle="modal" data-bs-target="#modal{{ $job->id }}">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                    <a href="{{ route('jobs.edit', $job->id) }}" class="btn btn-outline-primary btn-sm">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <button class="btn btn-outline-danger btn-sm" onclick="confirmDelete({{ $job->id }})">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </div>
                            
                            <form id="delete-form-{{ $job->id }}" action="{{ route('jobs.destroy', $job->id) }}" method="POST" class="d-none">
                                @csrf 
                                @method('DELETE')
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Detail Modal -->
                <div class="modal fade" id="modal{{ $job->id }}" tabindex="-1">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content shadow">
                            <div class="modal-header border-0 pb-0">
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body pt-0">
                                <div class="text-center mb-4">
                                    <div class="logo-circle-large bg-light d-inline-flex align-items-center justify-content-center mb-3">
                                        <span class="display-4 fw-bold text-primary">{{ strtoupper(substr($job->company, 0, 1)) }}</span>
                                    </div>
                                    <h4 class="fw-bold mb-2">{{ $job->title }}</h4>
                                    <p class="text-muted">{{ $job->company }}</p>
                                </div>
                                
                                <div class="detail-info">
                                    @if($job->description)
                                    <div class="mb-3 pb-3 border-bottom">
                                        <small class="text-muted d-block mb-2">Deskripsi</small>
                                        <p class="mb-0">{{ $job->description }}</p>
                                    </div>
                                    @endif
                                    
                                    <div class="d-flex align-items-center mb-3 pb-3 border-bottom">
                                        <div class="icon-box bg-danger bg-opacity-10 me-3">
                                            <i class="bi bi-geo-alt-fill text-danger"></i>
                                        </div>
                                        <div>
                                            <small class="text-muted d-block">Lokasi</small>
                                            <span class="fw-semibold">{{ $job->location }}</span>
                                        </div>
                                    </div>
                                    
                                    <div class="d-flex align-items-center mb-3 pb-3 border-bottom">
                                        <div class="icon-box bg-success bg-opacity-10 me-3">
                                            <i class="bi bi-currency-dollar text-success"></i>
                                        </div>
                                        <div>
                                            <small class="text-muted d-block">Gaji</small>
                                            <span class="fw-bold text-success">{{ $job->salary }}</span>
                                        </div>
                                    </div>
                                    
                                    @if($job->job_type)
                                    <div class="d-flex align-items-center">
                                        <div class="icon-box bg-primary bg-opacity-10 me-3">
                                            <i class="bi bi-briefcase-fill text-primary"></i>
                                        </div>
                                        <div>
                                            <small class="text-muted d-block">Tipe Pekerjaan</small>
                                            <span class="badge bg-primary">{{ $job->job_type }}</span>
                                        </div>
                                    </div>
                                    @endif
                                </div>
                            </div>
                            <div class="modal-footer border-0 pt-0">
    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Tutup</button>

    {{-- Jika user BUKAN admin, tampilkan tombol Lamar --}}
    @if(auth()->check() && auth()->user()->role !== 'admin')
        <form action="{{ route('apply.store', $job->id) }}" method="POST" enctype="multipart/form-data" class="d-flex align-items-center gap-2">
            @csrf
            <input type="file" name="cv" class="form-control form-control-sm" required>
            <button type="submit" class="btn btn-success btn-sm">
                <i class="bi bi-send-fill"></i> Lamar
            </button>
        </form>
    @endif

    {{-- Tombol Edit hanya untuk Admin --}}
    @if(auth()->check() && auth()->user()->role === 'admin')
        <a href="{{ route('jobs.edit', $job->id) }}" class="btn btn-primary">Edit Lowongan</a>
    @endif
</div>

                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        @endif
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        function confirmDelete(jobId) {
            if (confirm('Apakah Anda yakin ingin menghapus lowongan ini?')) {
                document.getElementById('delete-form-' + jobId).submit();
            }
        }
    </script>
</body>
</html>
@endsection