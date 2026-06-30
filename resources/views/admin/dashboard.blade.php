@extends('layouts/admin') <!-- মাস্টার লেআউট লোড করা হলো -->

@section('content')
    <div class="container-fluid mt-4">

        <!-- সাকসেস মেসেজ অ্যালার্ট (ডিলিট করার পর দেখাবে) -->
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary">Contact & Appointment Requests</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered align-middle" width="100%" cellspacing="0">
                        <thead class="table-dark">
                            <tr>
                                <th>SL</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Requested Date</th>
                                <th>Selected Services</th>
                                <th>Message</th>
                                <th>Submitted At</th>
                                <th class="text-center">Action</th> <!-- অ্যাকশন কলাম যুক্ত করা হলো -->
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($contacts as $key => $contact)
                                <tr>
                                    <td>{{ $contacts->firstItem() + $key }}</td>
                                    <td><strong>{{ $contact->name }}</strong></td>
                                    <td>{{ $contact->email }}</td>
                                    <td>{{ $contact->phone ?? 'N/A' }}</td>
                                    <td>{{ $contact->date ? \Carbon\Carbon::parse($contact->date)->format('d M, Y') : 'N/A' }}
                                    </td>
                                    <td>
                                        @if ($contact->services)
                                            @foreach ($contact->services as $service)
                                                <span
                                                    class="badge bg-primary text-white p-1 mb-1 d-inline-block">{{ $service }}</span>
                                            @endforeach
                                        @else
                                            <span class="badge bg-secondary text-white p-1">General Contact</span>
                                        @endif
                                    </td>
                                    <td>{{ Str::limit($contact->message, 30) }}</td>
                                    <td>{{ $contact->created_at->diffForHumans() }}</td>
                                    <td class="text-center">
                                        <div class="d-flex gap-2 justify-content-center">
                                            <!-- ভিউ বাটন (বুটস্ট্র্যাপ মোডাল ট্রিগার করবে) -->
                                            <button type="button" class="btn btn-info btn-sm text-white"
                                                data-bs-toggle="modal" data-bs-target="#viewModal{{ $contact->id }}">
                                                <i class="fas fa-eye"></i> View
                                            </button>

                                            <!-- ডিলিট বাটন ও ফর্ম -->
                                            <form action="{{ route('admin.contact.destroy', $contact->id) }}"
                                                method="POST"
                                                onsubmit="return confirm('Are you sure you want to delete this request?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm">
                                                    <i class="fas fa-trash"></i> Delete
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>

                                <!-- প্রতিটি রো-এর জন্য আলাদা ভিউ মোডাল (Popup) -->
                                <div class="modal fade" id="viewModal{{ $contact->id }}" tabindex="-1"
                                    aria-labelledby="viewModalLabel" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content">
                                            <div class="modal-header bg-primary text-white">
                                                <h5 class="modal-title" id="viewModalLabel">Details of {{ $contact->name }}
                                                </h5>
                                                <button type="button" class="btn-close btn-close-white"
                                                    data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                <p><strong>Name:</strong> {{ $contact->name }}</p>
                                                <p><strong>Email:</strong> {{ $contact->email }}</p>
                                                <p><strong>Phone:</strong> {{ $contact->phone ?? 'N/A' }}</p>
                                                <p><strong>Address:</strong> {{ $contact->address ?? 'N/A' }}</p>
                                                <p><strong>Requested Date:</strong>
                                                    {{ $contact->date ? \Carbon\Carbon::parse($contact->date)->format('d M, Y') : 'N/A' }}
                                                </p>
                                                <p><strong>Services:</strong>
                                                    @if ($contact->services)
                                                        {{ implode(', ', $contact->services) }}
                                                    @else
                                                        General Contact
                                                    @endif
                                                </p>
                                                <hr>
                                                <p><strong>Full Message:</strong></p>
                                                <div class="p-3 bg-light rounded border">
                                                    {{ $contact->message }}
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary"
                                                    data-bs-dismiss="modal">Close</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            @empty
                                <tr>
                                    <td colspan="9" class="text-center text-danger">No requests found yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- লারাভেল ডাইনামিক পেজিনেশন লিংক -->
                <div class="mt-3 d-flex justify-content-center">
                    {{ $contacts->links() }}
                </div>
            </div>
        </div>
    </div>
@endsection
