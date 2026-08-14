@extends('layouts.dashboard')

@section('title', 'Properties')
@section('page_title', 'Properties')

@section('content')
<div class="page-header">
    <h1>Properties</h1>
    <p>Manage all your rental properties</p>
</div>

<div class="content-card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
        <h2>All Properties</h2>
        <button style="background: #667eea; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; font-size: 1em;">
            + Add Property
        </button>
    </div>

    <table style="width: 100%; border-collapse: collapse;">
        <thead>
            <tr style="background: #f5f5f5; border-bottom: 2px solid #ddd;">
                <th style="padding: 15px; text-align: left; color: #333;">Property Name</th>
                <th style="padding: 15px; text-align: left; color: #333;">Location</th>
                <th style="padding: 15px; text-align: left; color: #333;">Units</th>
                <th style="padding: 15px; text-align: left; color: #333;">Occupied</th>
                <th style="padding: 15px; text-align: left; color: #333;">Monthly Rent</th>
                <th style="padding: 15px; text-align: center; color: #333;">Action</th>
            </tr>
        </thead>
        <tbody>
            <tr style="border-bottom: 1px solid #eee;">
                <td style="padding: 15px;">Sunrise Apartments</td>
                <td style="padding: 15px;">123 Main St</td>
                <td style="padding: 15px;">8</td>
                <td style="padding: 15px;">7</td>
                <td style="padding: 15px;">$8,000</td>
                <td style="padding: 15px; text-align: center;">
                    <button style="background: #667eea; color: white; padding: 5px 12px; border: none; border-radius: 3px; cursor: pointer; font-size: 0.9em;">
                        View
                    </button>
                </td>
            </tr>
            <tr style="border-bottom: 1px solid #eee;">
                <td style="padding: 15px;">Downtown Plaza</td>
                <td style="padding: 15px;">456 Park Ave</td>
                <td style="padding: 15px;">12</td>
                <td style="padding: 15px;">10</td>
                <td style="padding: 15px;">$12,000</td>
                <td style="padding: 15px; text-align: center;">
                    <button style="background: #667eea; color: white; padding: 5px 12px; border: none; border-radius: 3px; cursor: pointer; font-size: 0.9em;">
                        View
                    </button>
                </td>
            </tr>
            <tr style="border-bottom: 1px solid #eee;">
                <td style="padding: 15px;">Garden Terrace</td>
                <td style="padding: 15px;">789 Oak Blvd</td>
                <td style="padding: 15px;">6</td>
                <td style="padding: 15px;">5</td>
                <td style="padding: 15px;">$6,500</td>
                <td style="padding: 15px; text-align: center;">
                    <button style="background: #667eea; color: white; padding: 5px 12px; border: none; border-radius: 3px; cursor: pointer; font-size: 0.9em;">
                        View
                    </button>
                </td>
            </tr>
            <tr>
                <td style="padding: 15px;">Riverside Manor</td>
                <td style="padding: 15px;">321 River Rd</td>
                <td style="padding: 15px;">10</td>
                <td style="padding: 15px;">9</td>
                <td style="padding: 15px;">$9,500</td>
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
