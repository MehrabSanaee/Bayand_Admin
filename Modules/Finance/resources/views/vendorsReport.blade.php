@extends('dashboard::layouts.master')
@section('title' , 'لیست کارمزد های دریافتی پذیرندگان')
@section('breadcrumb')
    <div class="page-header">
        <div class="page-block">
            <div class="row align-items-center">
                <div class="col-md-12">
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="/">خانه</a></li>
                        <li class="breadcrumb-item"><a href="javascript: void(0)">حسابداری</a></li>
                        <li class="breadcrumb-item" aria-current="page">لیست کارمزد پذیرندگان</li>
                    </ul>
                </div>
                <div class="col-md-12">
                    <div class="page-header-title"><h2 class="mb-0">لیست کارمزد پذیرندگان</h2></div>

                </div>

            </div>
        </div>
    </div>

@endsection
@section('content')
    <div class="row" style="padding-left: 0">
        <div class="col-lg-3 col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-8">
                            <h3 class="mb-1">{{number_format((int)$vendorFactors->total_commission)}}ریال </h3>
                            <p class="text-muted mb-0">مجموع کارمزد دریافتی</p>
                        </div>
                        <div class="col-4 text-end">
                            <i class="ti ti-sum text-info f-36"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-8">
                            <h3 class="mb-1">{{number_format((int)$vendorFactors->total_tax)}}ریال </h3>
                            <p class="text-muted mb-0">کل مالیات بر ارزش افزوده</p>
                        </div>
                        <div class="col-4 text-end">
                            <i class="ti ti-receipt-tax text-success f-36"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-8">
                            <h3 class="mb-1">{{count($vendorFactors)}}</h3>
                            <p class="text-muted mb-0">تعداد پذیرندگان فعال</p>
                        </div>
                        <div class="col-4 text-end">
                            <i class="ti ti-shopping-cart text-warning f-36"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-3">
            <div class="d-print-none card mb-3">
                <div class="card-body" style="padding: 32px !important">
                    <ul class="actionBar list-inline ms-auto mb-0 d-flex flex-wrap"
                        style="justify-content: space-between;">
                        <li class="list-inline-item align-bottom">
                            <a disabled href="#" class="avtar avtar-s btn-link-secondary" data-bs-toggle="tooltip"
                               title="خروجی اکسل">
                                <i class="ph-duotone ph-file-xls f-22"></i>
                            </a>
                        </li>
                        <li class="list-inline-item align-bottom">
                            <a href="#" class="avtar avtar-s btn-link-secondary" data-bs-toggle="tooltip"
                               title="خروچی CSV">
                                <i class="ph-duotone ph-file-csv f-22"></i>
                            </a>
                        </li>
                        <li class="list-inline-item align-bottom">
                            <a href="#" class="avtar avtar-s btn-link-secondary bayand-confirm-btn"
                               data-bs-toggle="tooltip" title="خروجی عکس">
                                <i class="ph-duotone ph-file-image f-22"></i>
                            </a>
                        </li>
                        <li class="list-inline-item align-bottom">
                            <a href="#" class="avtar avtar-s btn-link-secondary bayand-reject-btn"
                               data-bs-toggle="tooltip" title="خروجی PDF">
                                <i class="ph-duotone ph-file-pdf f-22"></i>
                            </a>
                        </li>


                    </ul>
                </div>
            </div>
        </div>
    </div>


    {{-- Vendors Report Data--}}
    <div class="col-12">
        <div class="card">
            <div class="card-body" style="padding: 0">
                <div class="tab-content" id="myTabContent">
                    <div class="tab-pane fade show active" id="analytics-tab-1-pane" role="tabpanel"
                         aria-labelledby="analytics-tab-1" tabindex="0">
                        <div class="table-responsive">
                            <table class="table table-hover" id="pc-dt-simple-1">
                                <thead>
                                <tr>
                                    <th class="text-center">شناسه پذیرنده</th>
                                    <th class="text-center">نام پذیرنده</th>
                                    <th class="text-center">تعداد کمیسیون های دریافتی</th>
                                    <th class="text-center">کل کارمزد دریافتی</th>
                                    <th class="text-center">مالیات بر ارزش افزوده</th>
                                    <th class="text-center">مجموع با مالیات</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($vendorFactors as $data)
                                    <tr>
                                        <td class="text-center">{{$data->vendor_id}}</td>
                                        <td class="text-center">
                                            <div class="row align-items-center">

                                                <div class="col"><h6 class="mb-1"><span
                                                                class="text-truncate w-100">{{$data->vendor->name}}</span>
                                                    </h6>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-center">{{$data->total_factors}}</td>
                                        <td class="text-center">{{number_format($data->commission)}} ریال </td>
                                        <td class="text-center">{{number_format(($data->commission * 10 / 100))}} ریال </td>
                                        <td class="text-center">{{number_format((($data->commission * 10 / 100) + $data->commission))}}
                                            ریال
                                        </td>

                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
@endsection
@section('customJS')
    <!-- SheetJS for Excel and CSV -->
{{--    <script src="https://cdn.sheetjs.com/xlsx-0.20.0/package/dist/xlsx.full.min.js"></script>--}}

    <!-- jsPDF for PDF -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.31/jspdf.plugin.autotable.min.js"></script>

    <!-- html2canvas library for Image export -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>

    <script>
        document.addEventListener("DOMContentLoaded", function () {

            // --- 1. Excel Export ---
            const excelBtn = document.querySelector('a[title="خروجی اکسل"]');
            if (excelBtn) {
                excelBtn.addEventListener('click', function (e) {
                    e.preventDefault();
                    exportTableToExcel();
                });
            }

            // --- 2. CSV Export ---
            const csvBtn = document.querySelector('a[title="خروچی CSV"]'); // Note: Original had a typo
            if (csvBtn) {
                csvBtn.addEventListener('click', function (e) {
                    e.preventDefault();
                    exportTableToCSV();
                });
            }

            // --- 3. Image Export ---
            const imgBtn = document.querySelector('.bayand-confirm-btn');
            if (imgBtn) {
                imgBtn.addEventListener('click', function (e) {
                    e.preventDefault();
                    exportTableToImage();
                });
            }

            // --- 4. PDF Export ---
            const pdfBtn = document.querySelector('.bayand-reject-btn');
            if (pdfBtn) {
                pdfBtn.addEventListener('click', function (e) {
                    e.preventDefault();
                    exportTableToPDF();
                });
            }

            // ---------------------------------------------------------------------
            // Execution Functions
            // ---------------------------------------------------------------------

            // Function to extract clean table data
            function getTableData() {
                const table = document.getElementById("pc-dt-simple-1");
                const rows = table.querySelectorAll("tbody tr");
                const headers = [];
                const data = [];

                // Extract headers
                table.querySelectorAll("thead th").forEach(th => headers.push(th.innerText.trim()));

                // Extract table body
                rows.forEach(row => {
                    const rowData = [];
                    const cells = row.querySelectorAll("td");
                    cells.forEach(cell => {
                        // Gets text if cell contains h6 or span tags
                        rowData.push(cell.innerText.trim());
                    });
                    data.push(rowData);
                });

                return { headers, data };
            }

            // A) Excel
            function exportTableToExcel() {
                const { headers, data } = getTableData();
                // Add headers to the beginning of the data array
                const finalData = [headers, ...data];

                // Create Worksheet
                const ws = XLSX.utils.aoa_to_sheet(finalData);

                // Create Workbook
                const wb = XLSX.utils.book_new();
                XLSX.utils.book_append_sheet(wb, ws, "Report");

                // Download file
                XLSX.writeFile(wb, "vendor_report.xlsx");
            }

            // B) CSV
            function exportTableToCSV() {
                const { headers, data } = getTableData();
                const finalData = [headers, ...data];

                const ws = XLSX.utils.aoa_to_sheet(finalData);
                const csv = XLSX.utils.sheet_to_csv(ws);

                // Create temporary download link
                const blob = new Blob(["\ufeff" + csv], { type: 'text/csv;charset=utf-8;' }); // \ufeff for Persian support
                const link = document.createElement("a");
                const url = URL.createObjectURL(blob);

                link.setAttribute("href", url);
                link.setAttribute("download", "vendor_report.csv");
                link.style.visibility = 'hidden';
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
            }

            // C) PDF (Using Image method for correct Persian support)
            function exportTableToPDF() {
                const { jsPDF } = window.jspdf;
                const table = document.getElementById("pc-dt-simple-1");

                // 1. First take a screenshot of the table
                html2canvas(table, {
                    scale: 2, // Image quality
                    backgroundColor: "#ffffff"
                }).then(canvas => {
                    const imgData = canvas.toDataURL('image/png');

                    // 2. Setup PDF page (Landscape is better for tables)
                    const doc = new jsPDF({
                        orientation: "landscape",
                        unit: "px",
                        format: "a4"
                    });

                    const imgProps = doc.getImageProperties(imgData);
                    const pdfWidth = doc.internal.pageSize.getWidth();
                    // Calculate height maintaining aspect ratio
                    const pdfHeight = (imgProps.height * pdfWidth) / imgProps.width;

                    // 3. Add image to PDF
                    doc.addImage(imgData, 'PNG', 0, 0, pdfWidth, pdfHeight);
                    doc.save('vendor_report.pdf');
                });
            }

            // D) Image
            function exportTableToImage() {
                const table = document.getElementById("pc-dt-simple-1");

                // Use html2canvas to capture the table element
                html2canvas(table, {
                    scale: 2, // Increase image quality
                    backgroundColor: "#ffffff" // White background
                }).then(canvas => {
                    const link = document.createElement('a');
                    link.download = 'vendor_report.png';
                    link.href = canvas.toDataURL("image/png");
                    link.click();
                });
            }
        });
    </script>
@endsection