@extends('layouts.dashboard')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard')

@section('content')
<div class="page-header">
    <h1>Dashboard</h1>
    <p>Welcome to your property management system</p>
</div>

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-bottom: 30px;">
    <div class="content-card" style="border-top: 4px solid #667eea;">
        <h2 style="font-size: 1.2em;">📋 Total Properties</h2>
        <p style="font-size: 2em; color: #667eea; font-weight: bold; margin: 10px 0 0 0;">24</p>
    </div>

    <div class="content-card" style="border-top: 4px solid #764ba2;">
        <h2 style="font-size: 1.2em;">👥 Active Tenants</h2>
        <p style="font-size: 2em; color: #764ba2; font-weight: bold; margin: 10px 0 0 0;">156</p>
    </div>

    <div class="content-card" style="border-top: 4px solid #27ae60;">
        <h2 style="font-size: 1.2em;">💰 Revenue This Month</h2>
        <p style="font-size: 2em; color: #27ae60; font-weight: bold; margin: 10px 0 0 0;">$45,300</p>
    </div>

    <div class="content-card" style="border-top: 4px solid #e74c3c;">
        <h2 style="font-size: 1.2em;">🔧 Pending Maintenance</h2>
        <p style="font-size: 2em; color: #e74c3c; font-weight: bold; margin: 10px 0 0 0;">8</p>
    </div>
</div>

<div class="content-card">
    <h2>Quick Start</h2>
    <p>Use the sidebar menu on the left to navigate through different sections:</p>
    <ul style="list-style: none; padding: 0; margin-top: 20px;">
        <li style="padding: 10px; background: #f9f9f9; margin-bottom: 10px; border-radius: 5px;">
            <strong>📍 Properties</strong> - Manage all your properties
        </li>
        <li style="padding: 10px; background: #f9f9f9; margin-bottom: 10px; border-radius: 5px;">
            <strong>👥 Tenants</strong> - View and manage tenant information
        </li>
        <li style="padding: 10px; background: #f9f9f9; margin-bottom: 10px; border-radius: 5px;">
            <strong>💳 Payments</strong> - Track rental payments
        </li>
        <li style="padding: 10px; background: #f9f9f9; margin-bottom: 10px; border-radius: 5px;">
            <strong>🔧 Maintenance</strong> - Manage maintenance requests
        </li>
        <li style="padding: 10px; background: #f9f9f9; margin-bottom: 10px; border-radius: 5px;">
            <strong>📊 Reports</strong> - View detailed reports
        </li>
        <li style="padding: 10px; background: #f9f9f9; margin-bottom: 10px; border-radius: 5px;">
            <strong>👤 Users</strong> - Manage user accounts and roles
        </li>
        <li style="padding: 10px; background: #f9f9f9; margin-bottom: 10px; border-radius: 5px;">
            <strong>🔐 Role</strong> - Create CRUD UI for permissions and menu access
        </li>
        <li style="padding: 10px; background: #f9f9f9; border-radius: 5px;">
            <strong>⚙️ Settings</strong> - Adjust system settings
        </li>
    </ul>
</div>
@endsection
