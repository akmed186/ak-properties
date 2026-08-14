@extends('layouts.dashboard')

@section('title', 'Role Management')
@section('page_title', 'Role Management')

@section('content')
<div class="page-header">
    <h1>Role Management</h1>
    <p>Create and manage permission roles for users in the system.</p>
</div>

@if (session('success'))
    <div style="background:#eafaf1; border:1px solid #b6e7c8; color:#166534; padding:12px 15px; border-radius:8px; margin-bottom:20px;">
        {{ session('success') }}
    </div>
@endif

<form id="roleForm" method="POST" action="{{ route('roles.store') }}" style="margin-bottom: 25px;">
    @csrf
    <input type="hidden" id="roleId" name="role_id" value="">
    <div class="content-card">
        <h2>Add New Role</h2>
        <div style="display: grid; grid-template-columns: 1fr 180px; gap: 15px; align-items: end; margin-top: 20px;">
            <div>
                <label for="roleName" style="display:block; font-weight:600; margin-bottom:8px; color:#333;">Role Name</label>
                <input type="text" id="roleName" name="name" placeholder="Enter role name" style="width:100%; padding:12px; border:1px solid #ddd; border-radius:6px; font-size:1rem;" required>
            </div>
            <button id="saveRoleBtn" type="submit" style="padding:12px 18px; background:#667eea; color:white; border:none; border-radius:6px; font-weight:600; cursor:pointer;">Save Role</button>
        </div>

        <div class="content-card" style="margin-top: 25px; background: #fafafa;">
            <h2>Assign Menu Access</h2>
            <p style="margin-bottom: 20px; color:#666;">Select the sidebar menus this role can access.</p>

            <div style="display:flex; justify-content:space-between; align-items:center; background:#f6f7ff; padding:12px 16px; border-radius:8px; margin-bottom:22px;">
                <strong style="color:#333;">Menu Permissions</strong>
                <label style="display:flex; align-items:center; gap:8px; font-weight:600; color:#333;">
                    <input type="checkbox" id="checkAllMenus"> Check All
                </label>
            </div>

            <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 18px;">
                <label style="display:flex; align-items:center; gap:10px; background:#f9f9f9; padding:14px; border-radius:8px; border:1px solid #eee;">
                    <input type="checkbox" name="menus[]" value="dashboard" checked> Dashboard
                </label>
                <label style="display:flex; align-items:center; gap:10px; background:#f9f9f9; padding:14px; border-radius:8px; border:1px solid #eee;">
                    <input type="checkbox" name="menus[]" value="properties" checked> Properties
                </label>
                <label style="display:flex; align-items:center; gap:10px; background:#f9f9f9; padding:14px; border-radius:8px; border:1px solid #eee;">
                    <input type="checkbox" name="menus[]" value="tenants" checked> Tenants
                </label>
                <label style="display:flex; align-items:center; gap:10px; background:#f9f9f9; padding:14px; border-radius:8px; border:1px solid #eee;">
                    <input type="checkbox" name="menus[]" value="payments" checked> Payments
                </label>
                <label style="display:flex; align-items:center; gap:10px; background:#f9f9f9; padding:14px; border-radius:8px; border:1px solid #eee;">
                    <input type="checkbox" name="menus[]" value="maintenance" checked> Maintenance
                </label>
                <label style="display:flex; align-items:center; gap:10px; background:#f9f9f9; padding:14px; border-radius:8px; border:1px solid #eee;">
                    <input type="checkbox" name="menus[]" value="reports" checked> Reports
                </label>
                <label style="display:flex; align-items:center; gap:10px; background:#f9f9f9; padding:14px; border-radius:8px; border:1px solid #eee;">
                    <input type="checkbox" name="menus[]" value="roles"> Role
                </label>
                <label style="display:flex; align-items:center; gap:10px; background:#f9f9f9; padding:14px; border-radius:8px; border:1px solid #eee;">
                    <input type="checkbox" name="menus[]" value="users" checked> Users
                </label>
                <label style="display:flex; align-items:center; gap:10px; background:#f9f9f9; padding:14px; border-radius:8px; border:1px solid #eee;">
                    <input type="checkbox" name="menus[]" value="settings" checked> Settings
                </label>
            </div>
        </div>
    </div>
</form>

@php
    $menuItems = [
        'dashboard' => 'Dashboard',
        'properties' => 'Properties',
        'tenants' => 'Tenants',
        'payments' => 'Payments',
        'maintenance' => 'Maintenance',
        'reports' => 'Reports',
        'roles' => 'Role',
        'users' => 'Users',
        'settings' => 'Settings',
    ];
@endphp

<div class="content-card" style="margin-top: 25px;">
    <h2>Role List</h2>
    <table style="width:100%; border-collapse:collapse; margin-top:15px; table-layout: fixed;">
        <thead>
            <tr style="background:#f4f5fa;">
                <th style="padding:12px; text-align:left; border-bottom:1px solid #ddd; width: 180px;">Role Name</th>
                @foreach ($menuItems as $key => $label)
                    <th style="padding:10px 8px; text-align:center; border-bottom:1px solid #ddd; font-size:0.85rem;">{{ $label }}</th>
                @endforeach
                <th style="padding:12px; text-align:left; border-bottom:1px solid #ddd; width: 150px;">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($roles as $role)
                <tr>
                    <td style="padding:12px; border-bottom:1px solid #ddd; font-weight:600;">{{ $role->name }}</td>
                    @foreach ($menuItems as $key => $label)
                        @php
                            $hasAccess = in_array($key, $role->menu_access ?? [], true);
                        @endphp
                        <td style="padding:10px 8px; text-align:center; border-bottom:1px solid #ddd;">
                            @if ($hasAccess)
                                <span style="display:inline-flex; align-items:center; justify-content:center; width:22px; height:22px; border-radius:50%; background:#eafaf1; color:#198754; font-size:1rem; font-weight:bold;">✓</span>
                            @else
                                <span style="display:inline-flex; align-items:center; justify-content:center; width:22px; height:22px; border-radius:50%; background:#fbeaea; color:#dc3545; font-size:1rem; font-weight:bold;">✕</span>
                            @endif
                        </td>
                    @endforeach
                    <td style="padding:12px; border-bottom:1px solid #ddd;">
                        <button
                            type="button"
                            class="edit-role-btn"
                            data-role-id="{{ $role->id }}"
                            data-role-name="{{ $role->name }}"
                            data-menus="{{ implode(',', $role->menu_access ?? []) }}"
                            style="padding:6px 12px; background:#eaf3ff; color:#2d5fc1; border:none; border-radius:5px; margin-right:8px; cursor:pointer;">
                            Edit
                        </button>

                        <form method="POST" action="{{ route('roles.delete', $role->id) }}" style="display:inline-block;">
                            @csrf
                            <button type="submit" style="padding:6px 12px; background:#ffeaea; color:#c62828; border:none; border-radius:5px; cursor:pointer;">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="12" style="padding:12px; text-align:center; color:#666;">No roles found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const roleForm = document.getElementById('roleForm');
        const roleIdInput = document.getElementById('roleId');
        const roleNameInput = document.getElementById('roleName');
        const saveRoleBtn = document.getElementById('saveRoleBtn');
        const checkAll = document.getElementById('checkAllMenus');
        const menuChecks = document.querySelectorAll('input[name="menus[]"]');

        if (checkAll) {
            checkAll.addEventListener('change', function () {
                menuChecks.forEach(function (checkbox) {
                    checkbox.checked = checkAll.checked;
                });
            });
        }

        document.querySelectorAll('.edit-role-btn').forEach(function (button) {
            button.addEventListener('click', function () {
                const roleId = button.dataset.roleId || '';
                const roleName = button.dataset.roleName || '';
                const menuList = button.dataset.menus ? button.dataset.menus.split(',') : [];

                roleIdInput.value = roleId;
                roleNameInput.value = roleName;

                menuChecks.forEach(function (checkbox) {
                    checkbox.checked = menuList.includes(checkbox.value);
                });

                saveRoleBtn.textContent = 'Update Role';
                roleNameInput.focus();
            });
        });

        roleForm.addEventListener('submit', function () {
            if (! roleIdInput.value) {
                saveRoleBtn.textContent = 'Save Role';
            }
        });
    });
</script>
@endsection
