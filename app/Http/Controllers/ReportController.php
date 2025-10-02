<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Appointment;
use App\Models\Delivery;
use App\Models\Billing;
use App\Models\CaseOrder;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    /**
     * Show the reports page
     */
    public function index()
    {
        // Default load with no data
        return view('admin.reports.index');
    }

    /**
     * Generate reports preview
     */
    public function generate(Request $request)
    {
        $type = $request->input('type');
        $from = $request->input('from');
        $to   = $request->input('to');

        $reports = $this->getReports($type, $from, $to);

        return view('admin.reports.index', compact('reports', 'type', 'from', 'to'));
    }

    /**
     * Export Excel
     */
    public function exportExcel(Request $request)
    {
        $from = $request->query('from');
        $to   = $request->query('to');
        $type = $request->query('type');

        $reports = $this->getReports($type, $from, $to);

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Headers + fields
        switch ($type) {
            case 'appointments':
                $headers = ['ID', 'Patient Name', 'Schedule Date', 'Status'];
                $fields  = ['id', 'patient_name', 'schedule_datetime', 'status'];
                break;

            case 'deliveries':
                $headers = ['ID', 'Case Order ID', 'Delivered By', 'Created At'];
                $fields  = ['id', 'case_order_id', 'delivered_by', 'created_at'];
                break;

            case 'billing':
                $headers = ['ID', 'Case Order ID', 'Amount', 'Created At'];
                $fields  = ['id', 'case_order_id', 'amount', 'created_at'];
                break;

            case 'caseorder':
                $headers = ['ID', 'Clinic Name', 'Job Type', 'Created At'];
                $fields  = ['id', 'clinic_name', 'job_type', 'created_at'];
                break;

            case 'joborders_by_clinic':
                $headers = ['Clinic Name', 'Total Orders'];
                $fields  = ['clinic_name', 'total_orders'];
                break;

            case 'appointments_status':
                $headers = ['Status', 'Total Appointments'];
                $fields  = ['status', 'total'];
                break;

            case 'billing_summary':
                $headers = ['Total Amount', 'Invoices'];
                $fields  = ['total_amount', 'invoices'];
                break;

            case 'deliveries_by_rider':
                $headers = ['Rider', 'Total Deliveries'];
                $fields  = ['delivered_by', 'total_deliveries'];
                break;

            default:
                $headers = ['ID', 'Created At'];
                $fields  = ['id', 'created_at'];
                break;
        }

        // Write headers
        $col = 'A';
        foreach ($headers as $header) {
            $sheet->setCellValue($col . '1', $header);
            $col++;
        }

        // Write rows
        $row = 2;
        foreach ($reports as $report) {
            $col = 'A';
            foreach ($fields as $field) {
                $sheet->setCellValue($col . $row, $report->$field ?? 'N/A');
                $col++;
            }
            $row++;
        }

        $writer = new Xlsx($spreadsheet);
        $fileName = "{$type}_report.xlsx";
        $temp_file = tempnam(sys_get_temp_dir(), $fileName);
        $writer->save($temp_file);

        return response()->download($temp_file, $fileName)->deleteFileAfterSend(true);
    }

    /**
     * Export PDF
     */
    public function exportPdf(Request $request)
    {
        $from = $request->query('from');
        $to   = $request->query('to');
        $type = $request->query('type');

        $reports = $this->getReports($type, $from, $to);

        $pdf = Pdf::loadView('admin.reports.pdf', compact('reports', 'type', 'from', 'to'));
        return $pdf->download("{$type}_report.pdf");
    }

    /**
     * Helper function to fetch reports
     */
    private function getReports($type, $from, $to)
    {
        switch ($type) {
           case 'appointments':
    return Appointment::with(['caseOrder.patient','caseOrder.dentist'])
        ->whereBetween('schedule_datetime', [$from, $to])
        ->paginate(10);

            case 'deliveries':
                return Delivery::with(['caseOrder','rider'])
                    ->whereBetween('created_at', [$from, $to])
                    ->paginate(10);

            case 'billing':
                return Billing::with(['caseOrder','patient'])
                    ->whereBetween('created_at', [$from, $to])
                    ->paginate(10);

            case 'caseorder':
                return CaseOrder::with(['clinic','patient'])
                    ->whereBetween('created_at', [$from, $to])
                    ->paginate(10);

            // 🔹 New: Job Orders by Clinic
            case 'joborders_by_clinic':
                return CaseOrder::selectRaw('clinic_name, COUNT(*) as total_orders')
                    ->whereBetween('created_at', [$from, $to])
                    ->groupBy('clinic_name')
                    ->paginate(10);

            // 🔹 New: Appointments Status Breakdown
            case 'appointments_status':
                return Appointment::selectRaw('status, COUNT(*) as total')
                    ->whereBetween('schedule_datetime', [$from, $to])
                    ->groupBy('status')
                    ->paginate(10);

            // 🔹 New: Billing Totals
            case 'billing_summary':
                return Billing::selectRaw('SUM(amount) as total_amount, COUNT(*) as invoices')
                    ->whereBetween('created_at', [$from, $to])
                    ->paginate(10);

            // 🔹 New: Deliveries by Rider
            case 'deliveries_by_rider':
                return Delivery::selectRaw('delivered_by, COUNT(*) as total_deliveries')
                    ->whereBetween('created_at', [$from, $to])
                    ->groupBy('delivered_by')
                    ->paginate(10);

            default:
                return collect();
        }
    }
}
