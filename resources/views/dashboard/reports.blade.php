@extends('layouts.dashboard')

@section('title', 'Reports')
@section('page_title', 'Reports')

@section('content')
<div class="page-header">
    <h1>Reports</h1>
    <p>View detailed reports and analytics</p>
</div>

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px; margin-bottom: 30px;">
    <div class="content-card" style="cursor: pointer; border-left: 4px solid #667eea;">
        <h3 style="margin-bottom: 10px;">📊 Revenue Report</h3>
        <p>View monthly and yearly revenue breakdowns across all properties</p>
        <button style="margin-top: 15px; background: #667eea; color: white; padding: 8px 15px; border: none; border-radius: 4px; cursor: pointer;">
            Generate Report
        </button>
    </div>

    <div class="content-card" style="cursor: pointer; border-left: 4px solid #764ba2;">
        <h3 style="margin-bottom: 10px;">📈 Occupancy Report</h3>
        <p>Track occupancy rates and vacancy trends over time</p>
        <button style="margin-top: 15px; background: #764ba2; color: white; padding: 8px 15px; border: none; border-radius: 4px; cursor: pointer;">
            Generate Report
        </button>
    </div>

    <div class="content-card" style="cursor: pointer; border-left: 4px solid #27ae60;">
        <h3 style="margin-bottom: 10px;">💰 Financial Summary</h3>
        <p>Comprehensive financial overview and profit analysis</p>
        <button style="margin-top: 15px; background: #27ae60; color: white; padding: 8px 15px; border: none; border-radius: 4px; cursor: pointer;">
            Generate Report
        </button>
    </div>

    <div class="content-card" style="cursor: pointer; border-left: 4px solid #e74c3c;">
        <h3 style="margin-bottom: 10px;">🔧 Maintenance Report</h3>
        <p>Track maintenance costs and request trends</p>
        <button style="margin-top: 15px; background: #e74c3c; color: white; padding: 8px 15px; border: none; border-radius: 4px; cursor: pointer;">
            Generate Report
        </button>
    </div>

    <div class="content-card" style="cursor: pointer; border-left: 4px solid #3498db;">
        <h3 style="margin-bottom: 10px;">👥 Tenant Report</h3>
        <p>Detailed tenant information and lease status</p>
        <button style="margin-top: 15px; background: #3498db; color: white; padding: 8px 15px; border: none; border-radius: 4px; cursor: pointer;">
            Generate Report
        </button>
    </div>

    <div class="content-card" style="cursor: pointer; border-left: 4px solid #9b59b6;">
        <h3 style="margin-bottom: 10px;">💳 Payment Report</h3>
        <p>Payment history and collection status</p>
        <button style="margin-top: 15px; background: #9b59b6; color: white; padding: 8px 15px; border: none; border-radius: 4px; cursor: pointer;">
            Generate Report
        </button>
    </div>
</div>

<div class="content-card">
    <h2>Recent Reports</h2>
    <table style="width: 100%; border-collapse: collapse; margin-top: 20px;">
        <thead>
            <tr style="background: #f5f5f5; border-bottom: 2px solid #ddd;">
                <th style="padding: 15px; text-align: left; color: #333;">Report Type</th>
                <th style="padding: 15px; text-align: left; color: #333;">Generated</th>
                <th style="padding: 15px; text-align: left; color: #333;">Period</th>
                <th style="padding: 15px; text-align: center; color: #333;">Action</th>
            </tr>
        </thead>
        <tbody>
            <tr style="border-bottom: 1px solid #eee;">
                <td style="padding: 15px;">Revenue Report</td>
                <td style="padding: 15px;">Aug 10, 2026</td>
                <td style="padding: 15px;">July 2026</td>
                <td style="padding: 15px; text-align: center;">
                    <button style="background: #667eea; color: white; padding: 5px 12px; border: none; border-radius: 3px; cursor: pointer; font-size: 0.9em;">
                        Download
                    </button>
                </td>
            </tr>
            <tr style="border-bottom: 1px solid #eee;">
                <td style="padding: 15px;">Occupancy Report</td>
                <td style="padding: 15px;">Aug 05, 2026</td>
                <td style="padding: 15px;">June 2026</td>
                <td style="padding: 15px; text-align: center;">
                    <button style="background: #667eea; color: white; padding: 5px 12px; border: none; border-radius: 3px; cursor: pointer; font-size: 0.9em;">
                        Download
                    </button>
                </td>
            </tr>
            <tr>
                <td style="padding: 15px;">Financial Summary</td>
                <td style="padding: 15px;">Aug 01, 2026</td>
                <td style="padding: 15px;">July 2026</td>
                <td style="padding: 15px; text-align: center;">
                    <button style="background: #667eea; color: white; padding: 5px 12px; border: none; border-radius: 3px; cursor: pointer; font-size: 0.9em;">
                        Download
                    </button>
                </td>
            </tr>
        </tbody>
    </table>
</div>
@endsection
