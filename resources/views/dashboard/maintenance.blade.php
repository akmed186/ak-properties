@extends('layouts.dashboard')

@section('title', 'Maintenance')
@section('page_title', 'Maintenance')

@section('content')
<div class="page-header">
    <h1>Maintenance</h1>
    <p>Manage maintenance requests and repairs</p>
</div>

<div class="content-card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
        <h2>Maintenance Requests</h2>
        <button style="background: #667eea; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; font-size: 1em;">
            + New Request
        </button>
    </div>

    <table style="width: 100%; border-collapse: collapse;">
        <thead>
            <tr style="background: #f5f5f5; border-bottom: 2px solid #ddd;">
                <th style="padding: 15px; text-align: left; color: #333;">ID</th>
                <th style="padding: 15px; text-align: left; color: #333;">Property</th>
                <th style="padding: 15px; text-align: left; color: #333;">Issue</th>
                <th style="padding: 15px; text-align: left; color: #333;">Priority</th>
                <th style="padding: 15px; text-align: left; color: #333;">Status</th>
                <th style="padding: 15px; text-align: left; color: #333;">Date</th>
                <th style="padding: 15px; text-align: center; color: #333;">Action</th>
            </tr>
        </thead>
        <tbody>
            <tr style="border-bottom: 1px solid #eee;">
                <td style="padding: 15px;">#MR001</td>
                <td style="padding: 15px;">Sunrise Apartments</td>
                <td style="padding: 15px;">Leaking faucet - Unit 5B</td>
                <td style="padding: 15px;"><span style="background: #e74c3c; color: white; padding: 3px 8px; border-radius: 3px; font-size: 0.85em;">High</span></td>
                <td style="padding: 15px;"><span style="background: #f39c12; color: white; padding: 5px 10px; border-radius: 3px; font-size: 0.9em;">In Progress</span></td>
                <td style="padding: 15px;">Aug 10, 2026</td>
                <td style="padding: 15px; text-align: center;">
                    <button style="background: #667eea; color: white; padding: 5px 12px; border: none; border-radius: 3px; cursor: pointer; font-size: 0.9em;">
                        View
                    </button>
                </td>
            </tr>
            <tr style="border-bottom: 1px solid #eee;">
                <td style="padding: 15px;">#MR002</td>
                <td style="padding: 15px;">Downtown Plaza</td>
                <td style="padding: 15px;">HVAC repair</td>
                <td style="padding: 15px;"><span style="background: #27ae60; color: white; padding: 3px 8px; border-radius: 3px; font-size: 0.85em;">Low</span></td>
                <td style="padding: 15px;"><span style="background: #27ae60; color: white; padding: 5px 10px; border-radius: 3px; font-size: 0.9em;">Completed</span></td>
                <td style="padding: 15px;">Aug 08, 2026</td>
                <td style="padding: 15px; text-align: center;">
                    <button style="background: #667eea; color: white; padding: 5px 12px; border: none; border-radius: 3px; cursor: pointer; font-size: 0.9em;">
                        View
                    </button>
                </td>
            </tr>
            <tr style="border-bottom: 1px solid #eee;">
                <td style="padding: 15px;">#MR003</td>
                <td style="padding: 15px;">Garden Terrace</td>
                <td style="padding: 15px;">Broken window</td>
                <td style="padding: 15px;"><span style="background: #e74c3c; color: white; padding: 3px 8px; border-radius: 3px; font-size: 0.85em;">High</span></td>
                <td style="padding: 15px;"><span style="background: #3498db; color: white; padding: 5px 10px; border-radius: 3px; font-size: 0.9em;">Pending</span></td>
                <td style="padding: 15px;">Aug 12, 2026</td>
                <td style="padding: 15px; text-align: center;">
                    <button style="background: #667eea; color: white; padding: 5px 12px; border: none; border-radius: 3px; cursor: pointer; font-size: 0.9em;">
                        View
                    </button>
                </td>
            </tr>
            <tr>
                <td style="padding: 15px;">#MR004</td>
                <td style="padding: 15px;">Riverside Manor</td>
                <td style="padding: 15px;">Plumbing issue</td>
                <td style="padding: 15px;"><span style="background: #f39c12; color: white; padding: 3px 8px; border-radius: 3px; font-size: 0.85em;">Medium</span></td>
                <td style="padding: 15px;"><span style="background: #f39c12; color: white; padding: 5px 10px; border-radius: 3px; font-size: 0.9em;">In Progress</span></td>
                <td style="padding: 15px;">Aug 13, 2026</td>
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
