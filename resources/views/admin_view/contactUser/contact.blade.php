@extends('admin_view/layout/master')

@section('content')
    <div class="main-content">
        <h2 style="display: flex; gap: 10px;">Contact From User <span style="color: aquamarine">({{ count($contact_user) }})
                Message</span></h2>
        <div class="contact-page">
            <div class="contact-table">
                <div class="contact-header">
                    <div class="contact-user-name">Name</div>
                    <div class="contact-user-email">Email</div>
                    <div class="contact-user-title">Title</div>
                    <div class="contact-user-text">Message</div>
                    <div class="contact-user-date">Date</div>
                </div>

                @foreach ($contact_user as $item)
                    <div class="contact-data">
                        <div class="contact-user-name">{{ $item->user_name }}</div>
                        <div class="contact-user-email">{{ $item->user_email }}</div>
                        <div class="contact-user-title">{{ $item->title }}</div>
                        <div class="contact-user-text">{{ Str::words($item->message, 3, '...') }}</div>
                        <div class="contact-user-date">{{ $item->created_at->format('d-F-Y') }}</div>

                        <div class="dele-read-icon">
                            <a href="{{ route('admin#userMessage', $item->id) }}"><i class='bx bxs-message-square-detail'
                                    style="font-size: 17px"></i></a>
                            <button type="button" onclick="deleteContact({{ $item->id }})"><i class='bx bxs-trash-alt'
                                    style="font-size: 17px; color:red"></i></button>
                        </div>
                    </div>
                @endforeach

            </div>
        </div>
    </div>
@endsection

@section('script')
    <script>
        function deleteContact(id) {
            Swal.fire({
                title: "Are you sure?",
                text: "Delete to Contact From User",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Yes, delete it!"
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        title: "Deleted!",
                        text: "Your file has been deleted.",
                        icon: "success",
                    });

                    // delete function loading process
                    setTimeout(() => {
                        window.location.href = '/admin/deleteMessage/' +
                        id; // delete process (absolute path)
                    }, 2100);
                }
            });

        }
    </script>
@endsection
