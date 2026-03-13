<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Final Statement of Project Completed</title>
    <style>
        /* Exact formatting for Print/Excel emulation */
        body {
            font-family: Arial, sans-serif;
            font-size: 11px;
            margin: 0;
            background: #fff;
        }

        .page-container {
            width: 100%;
            max-width: 800px;
            /* A4 Portrait width approximation */
            margin: 0 auto;
            padding: 20px;
        }

        .text-center {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        .font-bold {
            font-weight: bold;
        }

        .uppercase {
            text-transform: uppercase;
        }

        .header-text {
            margin-bottom: 20px;
            line-height: 1.4;
        }

        .header-text h3,
        .header-text h4,
        .header-text h2 {
            margin: 2px 0;
        }

        .meta-table {
            width: 100%;
            margin-bottom: 15px;
            border-collapse: collapse;
        }

        .meta-table td {
            padding: 4px;
            vertical-align: top;
        }

        .meta-border-bottom {
            border-bottom: 1px solid #000;
            display: inline-block;
            min-width: 250px;
            font-weight: bold;
        }

        .excel-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        .excel-table th,
        .excel-table td {
            border: 1px solid #000;
            padding: 6px;
        }

        .excel-table th {
            background-color: #f0f0f0;
            text-align: center;
        }

        .signatures {
            width: 100%;
            margin-top: 50px;
            border-collapse: collapse;
            page-break-inside: avoid;
        }

        .signatures td {
            text-align: center;
            vertical-align: bottom;
            height: 80px;
            width: 33%;
        }

        .sig-line {
            border-top: 1px solid #000;
            width: 80%;
            margin: 0 auto;
            margin-bottom: 5px;
        }

        @media print {
            @page {
                margin: 0.5in;
                size: portrait;
            }

            .no-print {
                display: none;
            }
        }
    </style>
</head>

<body>
    <div class="text-center no-print"
        style="padding: 20px; background: #f8f9fa; border-bottom: 1px solid #ddd; margin-bottom: 20px;">
        <button onclick="window.print()" style="padding: 10px 20px; font-size: 16px; cursor: pointer;">Print
            Document</button>
    </div>

    <div class="page-container">
        <div class="header-text text-center">
            <h4>REPUBLIC OF THE PHILIPPINES</h4>
            <h4>NATIONAL IRRIGATION ADMINISTRATION</h4>
            <h4>PANGASINAN IRRIGATION MANAGEMENT OFFICE</h4>
            <br>
            <h2 class="uppercase" style="text-decoration: underline;">FINAL STATEMENT OF PROJECT COMPLETED</h2>
        </div>

        <table class="meta-table">
            <tr>
                <td width="15%">Project Name:</td>
                <td width="55%"><span class="meta-border-bottom uppercase">{{ $resolution->category }}</span></td>
                <td width="15%">Date Started:</td>
                <td width="15%"><span class="meta-border-bottom"></span></td>
            </tr>
            <tr>
                <td>Location:</td>
                <td><span class="meta-border-bottom uppercase">{{ $resolution->location }}</span></td>
                <td>Date Completed:</td>
                <td><span class="meta-border-bottom"></span></td>
            </tr>
            <tr>
                <td>IA Name:</td>
                <td><span class="meta-border-bottom uppercase">{{ $resolution->irrigators_association }}</span></td>
                <td></td>
                <td></td>
            </tr>
        </table>

        <table class="excel-table">
            <thead>
                <tr>
                    <th width="8%">ITEM NO.</th>
                    <th width="42%">DESCRIPTION OF WORK</th>
                    <th width="10%">UNIT</th>
                    <th width="12%">QUANTITY</th>
                    <th width="14%">UNIT COST (₱)</th>
                    <th width="14%">TOTAL AMOUNT (₱)</th>
                </tr>
            </thead>
            <tbody>
                @foreach($items as $item)
                    <tr>
                        <td class="text-center">{{ $item->item_no }}</td>
                        <td class="font-bold uppercase">{{ $item->description }}</td>
                        <td class="text-center">{{ $item->unit }}</td>
                        <td class="text-right">{{ number_format($item->quantity, 2) }}</td>
                        <td class="text-right">{{ number_format($item->unit_cost, 2) }}</td>
                        <td class="text-right font-bold">{{ number_format($item->total_amount, 2) }}</td>
                    </tr>
                @endforeach

                @for($i = 0; $i < (15 - $items->count()); $i++)
                    <tr>
                        <td>&nbsp;</td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>
                @endfor
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="5" class="text-right font-bold" style="font-size: 14px;">TOTAL PROJECT COST:</td>
                    <td class="text-right font-bold" style="font-size: 14px; text-decoration: underline double;">
                        {{ number_format($total_cost, 2) }}</td>
                </tr>
            </tfoot>
        </table>

        <table class="signatures">
            <tr>
                <td>
                    <div class="sig-line"></div>
                    <b>Prepared by</b><br>Project Engineer
                </td>
                <td>
                    <div class="sig-line"></div>
                    <b>Checked by</b><br>Head, Construction Unit
                </td>
                <td>
                    <div class="sig-line"></div>
                    <b>Approved by</b><br>IMO Manager
                </td>
            </tr>
        </table>
    </div>
</body>

</html>