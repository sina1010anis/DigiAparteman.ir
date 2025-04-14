<?php

namespace App\Http\Controllers\Panel;

use App\Exports\ExportReport;
use App\Http\Controllers\Controller;
use App\Http\Requests\ReportRequest;
use App\Http\Resources\ExportCost;
use App\Http\Resources\ExportCostResource;
use App\Repo\Core\Report\ReportDataDB;
use App\Repo\Core\Search\GetDataDB;
use App\Repo\FilterData\FilterCost;
use App\Repo\FilterData\FilterIntrface;
use App\Repo\Notife\SendNotife;
use App\Repo\Redirect\RedirectRequest;
use App\Repo\World\GetDataWorld;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Exception;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Morilog\Jalali\Jalalian;

class ReportController extends Controller
{

    use RedirectRequest, SendNotife;

    public function reportDataCost(ReportRequest $request)
    {

        try{

            $geter = new ReportDataDB($request->date_s, $request->date_e, $request->model);

            return $geter->getWorld()->whereSingel('type', '=', 'public')->withCost('costBreacks')->getOutput();

        }catch(\Exception $e){

            return $e;

        }

    }

    public function reportData(ReportRequest $request)
    {

        try{

            $geter = new ReportDataDB($request->date_s, $request->date_e, $request->model);

            return $geter->getWorld()->getOutput();

        }catch(\Exception $e){

            return $e;

        }

    }

    public function reportDataUser(ReportRequest $request)
    {

        try{

            $geter = new ReportDataDB($request->date_s, $request->date_e, $request->model);

            return $geter->getUser()->getOutput();

        }catch(\Exception $e){

            return $e;

        }

    }

    public function reportFactor(ReportRequest $request)
    {

        try{

            $geter = new ReportDataDB($request->date_s, $request->date_e, $request->model);

            return $geter->getWorld()->getOutput();

        }catch(\Exception $e){

            return $e;

        }

    }

    public function reportChartDataCost(ReportRequest $request)
    {

        try{

            $date_range = CarbonPeriod::create($request->date_s, $request->date_e);

            $dates = $date_range->toArray();

            $outeput = ['data' => [], 'label' => []];

            if (count($dates) <= 30) {

                foreach($dates as $date){

                    $outeput['label'][] = Jalalian::fromCarbon($date)->format('Y-m-d');

                    // $outeput['data'][] = $request->model::where('created_at', $date)->sum('total_price');

                    $outeput['data'][] = $request->model::where(['world_id' => auth()->user()->world_id, 'type' => 'public'])->whereDate('created_at', $date->toDateString())->sum('total_price');

                }

                return ['data' => collect($outeput['data'])->all(), 'label' => collect($outeput['label'])->all()];
            }

            return 'Error:Days';

        }catch(\Exception $e){

            return $e;

        }

    }

    public function reportChartData(string $filde, ReportRequest $request)
    {

        try{

            $date_range = CarbonPeriod::create($request->date_s, $request->date_e);

            $dates = $date_range->toArray();

            $outeput = ['data' => [], 'label' => []];

            if (count($dates) <= 30) {

                foreach($dates as $date){

                    $outeput['label'][] = Jalalian::fromCarbon($date)->format('Y-m-d');

                    // $outeput['data'][] = $request->model::where('created_at', $date)->sum('total_price');

                    $outeput['data'][] = $request->model::where(['world_id' => auth()->user()->world_id])->whereDate('created_at', $date->toDateString())->sum($filde);

                }

                return ['data' => collect($outeput['data'])->all(), 'label' => collect($outeput['label'])->all()];
            }

            return 'Error:Days';

        }catch(\Exception $e){

            return $e;

        }

    }

    public function reportChartDataUser(string $filde, ReportRequest $request)
    {

        try{

            $date_range = CarbonPeriod::create($request->date_s, $request->date_e);

            $dates = $date_range->toArray();

            $outeput = ['data' => [], 'label' => []];

            if (count($dates) <= 30) {

                foreach($dates as $date){

                    $outeput['label'][] = Jalalian::fromCarbon($date)->format('Y-m-d');

                    $outeput['data'][] = $request->model::where(['user_id' => auth()->user()->id])->whereDate('created_at', $date->toDateString())->sum($filde);

                }

                return ['data' => collect($outeput['data'])->all(), 'label' => collect($outeput['label'])->all()];
            }

            return 'Error:Days';

        }catch(\Exception $e){

            return $e;

        }

    }

    public function reportExportExcel(Request $request, FilterCost $filter)
    {

        try{

            if ($request->data != null) {

                // $data = new ExportCostResource(collect(json_decode($request->data)));

                $data = $filter->make(json_decode($request->data));

                return Excel::download(new ExportReport($data), 'report.xlsx');

            }

            throw new Exception('Error');

        }catch(Exception $e){

            dd($e->getMessage());

            return $this->redirectBackError();

        }

    }

    public function reportExportExcelAll($filter, Request $request)
    {

        $filter = (new $filter);

        try{

            if ($request->data != null) {

                // $data = new ExportCostResource(collect(json_decode($request->data)));

                $data = $filter->make(json_decode($request->data));

                return Excel::download(new ExportReport($data), 'report.xlsx');

            }

            throw new Exception('Error');

        }catch(Exception $e){

            dd($e->getMessage());

            return $this->redirectBackError();

        }

    }

    public function reportChartDataPayment(string $filde, ReportRequest $request)
    {

        try{

            $date_range = CarbonPeriod::create($request->date_s, $request->date_e);

            $dates = $date_range->toArray();

            $outeput = ['data' => [], 'label' => []];

            if (count($dates) <= 30) {

                foreach($dates as $date){

                    $outeput['label'][] = Jalalian::fromCarbon($date)->format('Y-m-d');

                    // $outeput['data'][] = $request->model::where('created_at', $date)->sum('total_price');

                    $outeput['data'][] = $request->model::where(['world_id' => auth()->user()->world_id])->whereDate('created_at', $date->toDateString())->sum($filde);

                }

                return ['data' => collect($outeput['data'])->all(), 'label' => collect($outeput['label'])->all()];
            }

            return 'Error:Days';

        }catch(\Exception $e){

            return $e;

        }

    }

    public function reportDataPayment(ReportRequest $request)
    {

        try{

            $geter = new ReportDataDB($request->date_s, $request->date_e, $request->model);

            $data = (is_acco()) ? $geter->getWorld()->withNormal('user')->withFunction('costBreack', function ($query){
                return $query->with('cost');
            })->getOutput() : $geter->getUser()->withNormal('user')->withFunction('costBreack', function ($query){
                return $query->with('cost');
            })->getOutput();

            return $data;

        }catch(\Exception $e){

            return $e;

        }

    }

}
