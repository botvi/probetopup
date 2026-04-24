@extends('template-admin.layout')

@section('content')
<div class="pc-container">
    <div class="pc-content">
        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5>Data Akun Login (Untuk Top Up)</h5>
                        <span class="badge bg-light-primary text-primary">{{ $data->count() }} Total Data</span>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Waktu Submit</th>
                                        <th>Detail Akun (Looping Logins)</th>
                                        <th class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($data as $item)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>
                                            <span class="text-muted"><i class="ti ti-calendar me-1"></i>{{ $item->created_at->format('d M Y') }}</span><br>
                                            <span class="text-muted"><i class="ti ti-clock me-1"></i>{{ $item->created_at->format('H:i') }}</span>
                                        </td>
                                        <td>
                                            <div class="accordion accordion-flush shadow-sm border rounded" id="accordionFlushExample{{ $item->id }}">
                                                @php $logins = is_array($item->data) ? $item->data : json_decode($item->data, true); @endphp
                                                @foreach($logins as $index => $login)
                                                <div class="accordion-item">
                                                    <h2 class="accordion-header" id="flush-heading{{ $item->id }}{{ $index }}">
                                                        <button class="accordion-button collapsed py-2" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapse{{ $item->id }}{{ $index }}">
                                                            <div class="d-flex align-items-center">
                                                                <span class="badge bg-primary me-2">{{ $login['method'] ?? 'Method' }}</span>
                                                                <span class="text-dark fw-bold">{{ $login['email'] ?? ($login['email1'] ?? 'No identifier') }}</span>
                                                            </div>
                                                        </button>
                                                    </h2>
                                                    <div id="flush-collapse{{ $item->id }}{{ $index }}" class="accordion-collapse collapse" data-bs-parent="#accordionFlushExample{{ $item->id }}">
                                                        <div class="accordion-body bg-light">
                                                            <div class="row">
                                                                @foreach($login as $key => $value)
                                                                    @if(!in_array($key, ['method', 'timestamp']))
                                                                    <div class="col-md-6 mb-2">
                                                                        <small class="text-muted d-block text-uppercase" style="font-size: 10px;">{{ $key }}</small>
                                                                        <span class="fw-bold">{{ $value }}</span>
                                                                    </div>
                                                                    @endif
                                                                @endforeach
                                                                @if(isset($login['timestamp']))
                                                                <div class="col-12 mt-2 border-top pt-2">
                                                                    <small class="text-muted">Logged at: {{ $login['timestamp'] }}</small>
                                                                </div>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                @endforeach
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            <form action="{{ route('data-uc.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-light-danger btn-icon" title="Hapus">
                                                    <i class="ti ti-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="4" class="text-center py-4 text-muted">Belum ada data terkumpul.</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection