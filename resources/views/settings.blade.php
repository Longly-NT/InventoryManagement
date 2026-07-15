@extends('layouts.app')
@section('title','Settings')
@section('content')
@php($adminImage = $admin->profileImage ? 'data:'.$admin->profileImage->mime_type.';base64,'.$admin->profileImage->image_data : null)
<div class="settings-heading"><h1>Settings</h1><button class="secondary" type="button" data-settings-tab="edit">✎&nbsp; Edit</button></div>
<div class="tabs settings-tabs"><button class="active" type="button" data-settings-tab="profile">Profile</button><button type="button" data-settings-tab="edit">Edit Profile</button><button type="button" data-settings-tab="security">Security</button></div>

<section class="settings-pane active" data-pane="profile">
    <div class="profile-card figma-profile">
        <div class="profile-photo">
            @if($adminImage)
                <img class="profile-photo-image" src="{{ $adminImage }}" alt="{{ $admin->admin_name }} profile photo">
            @else
                <div class="person-placeholder"><span></span></div>
            @endif
            <h2>{{ $admin->admin_name }}</h2><span>★ Admin</span>
        </div>
        <section><h3>Admin Details</h3><div class="detail-row"><span>Full Name</span><b>{{ $admin->admin_name }}</b></div><div class="detail-row"><span>Admin ID</span><b>{{ str_pad($admin->admin_id,3,'0',STR_PAD_LEFT) }}</b></div><div class="detail-row"><span>Email Address</span><b>{{ $admin->admin_email }}</b></div><div class="detail-row"><span>Phone Number</span><b>{{ $admin->admin_phone }}</b></div></section>
    </div>
</section>

<section class="settings-pane" data-pane="edit">
    <form class="profile-card figma-profile" method="POST" action="{{ route('settings.update') }}" enctype="multipart/form-data">@csrf @method('PUT')
        <div class="profile-photo">
            @if($adminImage)
                <img class="profile-photo-image" src="{{ $adminImage }}" alt="{{ $admin->admin_name }} profile photo">
            @else
                <div class="person-placeholder"><span></span></div>
            @endif
            <h2>{{ $admin->admin_name }}</h2><span>★ Admin</span>
        </div>
        <section><h3>Edit Admin Details</h3><label><span>Full Name</span><input name="admin_name" value="{{ old('admin_name',$admin->admin_name) }}" required></label><label><span>Admin ID</span><input value="{{ str_pad($admin->admin_id,3,'0',STR_PAD_LEFT) }}" disabled></label><label><span>Email Address</span><input type="email" name="admin_email" value="{{ old('admin_email',$admin->admin_email) }}" required></label><label><span>Phone Number</span><input name="admin_phone" value="{{ old('admin_phone',$admin->admin_phone) }}" required></label><label><span>Profile Photo</span><input type="file" name="admin_img" accept=".jpg,.jpeg,.png,.webp"></label><button class="primary">Save Changes</button></section>
    </form>
</section>

<section class="settings-pane" data-pane="security">
    <form class="security-card" method="POST" action="{{ route('settings.update') }}">@csrf @method('PUT')
        <input type="hidden" name="admin_name" value="{{ $admin->admin_name }}"><input type="hidden" name="admin_email" value="{{ $admin->admin_email }}"><input type="hidden" name="admin_phone" value="{{ $admin->admin_phone }}">
        <h2>Change Password</h2><p>Update your password to keep your account secure.</p><label>New Password<input type="password" name="password" minlength="8" required placeholder="Enter new password"></label><label>Confirm Password<input type="password" name="password_confirmation" minlength="8" required placeholder="Confirm new password"></label><button class="primary">Update Password</button>
    </form>
</section>
@endsection
