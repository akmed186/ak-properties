@extends('layouts.dashboard')

@section('title', 'Payments')
@section('page_title', 'Payments')

@section('content')
<div class="page-header">
    <h1>Payments</h1>
    <p>Track and manage rental payments</p>
</div>

<div class="content-card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
        <h2>Payment History</h2>
        <button style="background: #667eea; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; font-size: 1em;">
            + Record Payment
        </button>
    </div>

    <table style="width: 100%; border-collapse: collapse;">
        <thead>
            <tr style="background: #f5f5f5; border-bottom: 2px solid #ddd;">
                <th style="padding: 15px; text-align: left; color: #333;">Tenant</th>
                <th style="padding: 15px; text-align: left; color: #333;">Property</th>
                <th style="padding: 15px; text-align: left; color: #333;">Amount</th>
                <th style="padding: 15px; text-align: left; color: #333;">Payment Date</th>
                <th style="padding: 15px; text-align: left; color: #333;">Status</th>
                <th style="padding: 15px; text-align: center; color: #333;">Action</th>
            </tr>
        </thead>
        <tbody>
            <tr style="border-bottom: 1px solid #eee;">
                <td style="padding: 15px;">John Smith</td>
                <td style="padding: 15px;">Sunrise Apartments</td>
                <td style="padding: 15px;">$1,200</td>
                <td style="padding: 15px;">Aug 10, 2026</td>
                <td style="padding: 15px;"><span style="background: #27ae60; color: white; padding: 5px 10px; border-radius: 3px; font-size: 0.9em;">Received</span></td>
                <td style="padding: 15px; text-align: center;">
                    <button style="background: #667eea; color: white; padding: 5px 12px; border: none; border-radius: 3px; cursor: pointer; font-size: 0.9em;">
                        View
                    </button>
                </td>
            </tr>
            <tr style="border-bottom: 1px solid #eee;">
                <td style="padding: 15px;">Sarah Johnson</td>
                <td style="padding: 15px;">Downtown Plaza</td>
                <td style="padding: 15px;">$1,800</td>
                <td style="padding: 15px;">Aug 08, 2026</td>
                <td style="padding: 15px;"><span style="background: #27ae60; color: white; padding: 5px 10px; border-radius: 3px; font-size: 0.9em;">Received</span></td>
                <td style="padding: 15px; text-align: center;">
                    <button style="background: #667eea; color: white; padding: 5px 12px; border: none; border-radius: 3px; cursor: pointer; font-size: 0.9em;">
                        View
                    </button>
                </td>
            </tr>
            <tr style="border-bottom: 1px solid #eee;">
                <td style="padding: 15px;">Michael Brown</td>
                <td style="padding: 15px;">Garden Terrace</td>
                <td style="padding: 15px;">$1,100</td>
                <td style="padding: 15px;">Sep 01, 2026</td>
                <td style="padding: 15px;"><span style="background: #f39c12; color: white; padding: 5px 10px; border-radius: 3px; font-size: 0.9em;">Pending</span></td>
                <td style="padding: 15px; text-align: center;">
                    <button style="background: #667eea; color: white; padding: 5px 12px; border: none; border-radius: 3px; cursor: pointer; font-size: 0.9em;">
                        View
                    </button>
                </td>
            </tr>
            <tr>
                <td style="padding: 15px;">Emily Davis</td>
                <td style="padding: 15px;">Riverside Manor</td>
                <td style="padding: 15px;">$1,400</td>
                <td style="padding: 15px;">Aug 15, 2026</td>
                <td style="padding: 15px;"><span style="background: #27ae60; color: white; padding: 5px 10px; border-radius: 3px; font-size: 0.9em;">Received</span></td>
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
