@extends('layouts.dashboard')

@section('title', 'Settings')
@section('page_title', 'Settings')

@section('content')
<div class="page-header">
    <h1>Settings</h1>
    <p>Manage system settings and preferences</p>
</div>

<div class="content-card">
    <h2 style="margin-bottom: 30px;">System Settings</h2>

    <div style="border-bottom: 1px solid #eee; padding-bottom: 30px; margin-bottom: 30px;">
        <h3 style="color: #333; margin-bottom: 20px;">Account Settings</h3>
        <div style="display: grid; gap: 20px;">
            <div>
                <label style="display: block; color: #333; margin-bottom: 8px; font-weight: 500;">Company Name</label>
                <input type="text" value="AK Properties" style="width: 100%; max-width: 400px; padding: 10px; border: 1px solid #ddd; border-radius: 5px; font-size: 1em;">
            </div>
            <div>
                <label style="display: block; color: #333; margin-bottom: 8px; font-weight: 500;">Email Address</label>
                <input type="email" value="admin@gmail.com" style="width: 100%; max-width: 400px; padding: 10px; border: 1px solid #ddd; border-radius: 5px; font-size: 1em;">
            </div>
            <div>
                <label style="display: block; color: #333; margin-bottom: 8px; font-weight: 500;">Phone Number</label>
                <input type="tel" value="+1 (555) 123-4567" style="width: 100%; max-width: 400px; padding: 10px; border: 1px solid #ddd; border-radius: 5px; font-size: 1em;">
            </div>
        </div>
    </div>

    <div style="border-bottom: 1px solid #eee; padding-bottom: 30px; margin-bottom: 30px;">
        <h3 style="color: #333; margin-bottom: 20px;">Notification Settings</h3>
        <div style="display: grid; gap: 15px;">
            <label style="display: flex; align-items: center; cursor: pointer;">
                <input type="checkbox" checked style="width: 18px; height: 18px; cursor: pointer; margin-right: 10px;">
                <span>Email notifications for new payments</span>
            </label>
            <label style="display: flex; align-items: center; cursor: pointer;">
                <input type="checkbox" checked style="width: 18px; height: 18px; cursor: pointer; margin-right: 10px;">
                <span>Email notifications for maintenance requests</span>
            </label>
            <label style="display: flex; align-items: center; cursor: pointer;">
                <input type="checkbox" style="width: 18px; height: 18px; cursor: pointer; margin-right: 10px;">
                <span>Email notifications for tenant inquiries</span>
            </label>
            <label style="display: flex; align-items: center; cursor: pointer;">
                <input type="checkbox" checked style="width: 18px; height: 18px; cursor: pointer; margin-right: 10px;">
                <span>Weekly summary report</span>
            </label>
        </div>
    </div>

    <div style="border-bottom: 1px solid #eee; padding-bottom: 30px; margin-bottom: 30px;">
        <h3 style="color: #333; margin-bottom: 20px;">Display Settings</h3>
        <div style="display: grid; gap: 20px;">
            <div>
                <label style="display: block; color: #333; margin-bottom: 8px; font-weight: 500;">Theme</label>
                <select style="width: 100%; max-width: 400px; padding: 10px; border: 1px solid #ddd; border-radius: 5px; font-size: 1em;">
                    <option selected>Light</option>
                    <option>Dark</option>
                    <option>Auto</option>
                </select>
            </div>
            <div>
                <label style="display: block; color: #333; margin-bottom: 8px; font-weight: 500;">Currency</label>
                <select style="width: 100%; max-width: 400px; padding: 10px; border: 1px solid #ddd; border-radius: 5px; font-size: 1em;">
                    <option selected>USD ($)</option>
                    <option>EUR (€)</option>
                    <option>GBP (£)</option>
                    <option>CAD ($)</option>
                </select>
            </div>
            <div>
                <label style="display: block; color: #333; margin-bottom: 8px; font-weight: 500;">Date Format</label>
                <select style="width: 100%; max-width: 400px; padding: 10px; border: 1px solid #ddd; border-radius: 5px; font-size: 1em;">
                    <option selected>MM/DD/YYYY</option>
                    <option>DD/MM/YYYY</option>
                    <option>YYYY-MM-DD</option>
                </select>
            </div>
        </div>
    </div>

    <div style="padding-bottom: 30px;">
        <h3 style="color: #333; margin-bottom: 20px;">Security</h3>
        <button style="background: #667eea; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; font-size: 1em; margin-right: 10px;">
            Change Password
        </button>
        <button style="background: #95a5a6; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; font-size: 1em;">
            Two-Factor Authentication
        </button>
    </div>

    <div style="background: #fff3cd; border-left: 4px solid #ffc107; padding: 15px; border-radius: 5px; margin-top: 30px;">
        <p style="color: #856404;"><strong>Danger Zone:</strong></p>
        <button style="background: #e74c3c; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; font-size: 1em; margin-top: 10px;">
            Delete Account
        </button>
    </div>

    <div style="margin-top: 30px; display: flex; gap: 10px;">
        <button style="background: #667eea; color: white; padding: 12px 30px; border: none; border-radius: 5px; cursor: pointer; font-size: 1em; font-weight: 600;">
            Save Changes
        </button>
        <button style="background: #95a5a6; color: white; padding: 12px 30px; border: none; border-radius: 5px; cursor: pointer; font-size: 1em;">
            Cancel
        </button>
    </div>
</div>
@endsection
