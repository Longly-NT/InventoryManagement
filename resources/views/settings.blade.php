@extends('layouts.app') @section('title', 'Settings') @section('content')<div class="page-head">
        <h1>Settings</h1>
    </div>
    <div class="tabs"><button class="active">Profile</button><button>Security</button></div>
    <form class="profile-card" method="POST" action="{{ route('settings.update') }}">@csrf @method('PUT')<div
            class="profile-photo">
            <div>♙</div>
            <h2>{{ $admin->admin_name }}</h2><span>★ Admin</span>
        </div>
        <section>
            <h3>Admin Details</h3><label><span>Full Name</span><input name="admin_name"
                    value="{{ old('admin_name', $admin->admin_name) }}" required></label><label><span>Admin ID</span><input
                    value="{{ str_pad($admin->admin_id, 3, '0', STR_PAD_LEFT) }}" disabled></label><label><span>Email
                    Address</span><input type="email" name="admin_email"
                    value="{{ old('admin_email', $admin->admin_email) }}" required></label><label><span>Phone
                    Number</span><input name="admin_phone" value="{{ old('admin_phone', $admin->admin_phone) }}"
                    required></label><label><span>New Password</span><input type="password" name="password"
                    placeholder="Leave blank to keep current"></label><label><span>Confirm Password</span><input
                    type="password" name="password_confirmation"></label><button class="primary">Save changes</button>
        </section>
</form>@endsection