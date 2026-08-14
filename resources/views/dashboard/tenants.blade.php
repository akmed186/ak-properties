@extends('layouts.dashboard')

@section('title', 'Tenants')
@section('page_title', 'Tenants')

@section('content')
<div class="page-header">
    <h1>Tenants</h1>
    <p>Manage tenant information and details</p>
</div>

<div class="content-card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
        <h2>Active Tenants</h2>
        <button style="background: #667eea; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; font-size: 1em;">
            + Add Tenant
        </button>
    </div>

    <table style="width: 100%; border-collapse: collapse;">
        <thead>
            <tr style="background: #f5f5f5; border-bottom: 2px solid #ddd;">
                <th style="padding: 15px; text-align: left; color: #333;">Name</th>
                <th style="padding: 15px; text-align: left; color: #333;">Email</th>
                <th style="padding: 15px; text-align: left; color: #333;">Phone</th>
                <th style="padding: 15px; text-align: left; color: #333;">Property</th>
                <th style="padding: 15px; text-align: left; color: #333;">Lease End</th>
                <th style="padding: 15px; text-align: center; color: #333;">Action</th>
            </tr>
        </thead>
        <tbody>
            <tr style="border-bottom: 1px solid #eee;">
                <td style="padding: 15px;">John Smith</td>
                <td style="padding: 15px;">john.smith@email.com</td>
                <td style="padding: 15px;">555-0101</td>
                <td style="padding: 15px;">Sunrise Apartments</td>
                <td style="padding: 15px;">Dec 2025</td>
                <td style="padding: 15px; text-align: center;">
                    <button style="background: #667eea; color: white; padding: 5px 12px; border: none; border-radius: 3px; cursor: pointer; font-size: 0.9em;">
                        View
                    </button>
                </td>
            </tr>
            <tr style="border-bottom: 1px solid #eee;">
                <td style="padding: 15px;">Sarah Johnson</td>
                <td style="padding: 15px;">sarah.j@email.com</td>
                <td style="padding: 15px;">555-0102</td>
                <td style="padding: 15px;">Downtown Plaza</td>
                <td style="padding: 15px;">Jun 2026</td>
                <td style="padding: 15px; text-align: center;">
                    <button style="background: #667eea; color: white; padding: 5px 12px; border: none; border-radius: 3px; cursor: pointer; font-size: 0.9em;">
                        View
                    </button>
                </td>
            </tr>
            <tr style="border-bottom: 1px solid #eee;">
                <td style="padding: 15px;">Michael Brown</td>
                <td style="padding: 15px;">m.brown@email.com</td>
                <td style="padding: 15px;">555-0103</td>
                <td style="padding: 15px;">Garden Terrace</td>
                <td style="padding: 15px;">Mar 2026</td>
                <td style="padding: 15px; text-align: center;">
                    <button style="background: #667eea; color: white; padding: 5px 12px; border: none; border-radius: 3px; cursor: pointer; font-size: 0.9em;">
                        View
                    </button>
                </td>
            </tr>
            <tr>
                <td style="padding: 15px;">Emily Davis</td>
                <td style="padding: 15px;">emily.d@email.com</td>
                <td style="padding: 15px;">555-0104</td>
                <td style="padding: 15px;">Riverside Manor</td>
                <td style="padding: 15px;">Sep 2025</td>
                <td style="padding: 15px; text-align: center;">
                    <button style="background: #667eea; color: white; padding: 5px 12px; border: none; border-radius: 3px; cursor: pointer; font-size: 0.9em;">
                        View
                    </button>
                </td>
            </tr>
        </tbody>
    </table>
</div>
@endsection
