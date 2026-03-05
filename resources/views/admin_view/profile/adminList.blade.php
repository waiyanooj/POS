@extends('admin_view/layout/master')

@section('content')
    <!-- Content -->
    <div class="main-content">
        <div class="admin-list-page">

            <div class="user-list">
                <a href="{{ route('admin#accountList',['accountType'=>'user']) }}">User List</a>

                <form action="{{ route('admin#accountList', ['accountType'=>'admin']) }}" method="get">
                    @csrf
                <div class="search">
                    <input type="text" name="searchKey" value="{{ request('searchKey') }}" placeholder="Enter Search Key...">
                    <button type="submit"><i class='bx bx-search-alt-2' style='color:#ffffff; font-size: 20px;' ></i></button>
                </div>
                </form>
            </div>

            
            <div class="admin-list-title">
                <div class="admin-id"><span>ID</span></div>
                <div class="admin-name-list">Name</div>
                <div class="admin-email-list">Email</div>
                <div class="admin-addr-list">Address</div>
                <div class="admin-phone-list">Phone</div>
                <div class="admin-role-list">Role</div>
                <div class="admin-create-list">Create Date</div>
                <div class="admin-platform-list">Platform</div>
            </div>

            @if ($account_count != null)
                @foreach ($accounts as $item)
                <div class="admin-data">
                <div class="admin-id-data"><span>{{ $item->id }}</span></div>
                <div class="admin-name-data">{{ $item->name }}</div>
                <div class="admin-email-data">{{ $item->email }}</div>
                <div class="admin-addr-data">{{ $item->address == null ? '-' : $item->address }}</div>
                <div class="admin-phone-data">{{ $item->phone == null ? '-' : $item->phone }}</div>
                <div class="admin-role-data">
                    @if ($item->role == 'SuperAdmin')
                        <span style="color: gold">Super Admin</span>
                    @elseif ($item->role == 'admin')
                        <span style="color: rgb(164, 124, 20)">Admin</span>
                    @endif
                </div>
                <div class="admin-create-date">{{ $item->created_at->format('d-F-Y') }}</div>
                <div class="admin-platform-data" >
                    {{ $item->provider }}
                </div>
                <div class="btn-btn">
                     <button type="button" @if ($item->role == 'SuperAdmin') disabled @endif onclick="deleteAccount({{ $item->id }})"><i class='bx bxs-trash-alt' style='color:#ff0000; font-size: 23px;'  ></i></button>
                </div>
            </div>
            @endforeach

            @else 
            <div class="admin-data" style="display: flex; align-items: center; justify-content: center; font-size: 20px; color: gray;">There is No Data!</div>
            @endif
            
            

        </div>
    </div>
@endsection

@section('script')
<script>
    var accountList = '{{ $accountType }}'
    function deleteAccount(id){
        Swal.fire({
            title: "Are you sure?",
            text: "You won't be able to revert this!",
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
                  window.location.href = '/admin/profile/'+ accountList +'/delete/' + id; // delete process (absolute path)
                }, 2100);
            }
            });
        
    }
</script>
@endsection