<?php

namespace App\Http\Controllers;

use App\Models\DailyTimeRecord;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class DailyTimeRecordController extends Controller
{
    public function index()
    {
        $records = DailyTimeRecord::where('user_id', auth()->id())->orderBy('date', 'asc')->get();
        return view('daily-time-record', compact('records'));
    }
    public function punch()
    {
        $records = DailyTimeRecord::where('user_id', auth()->id())->orderBy('date', 'asc')->get();
        if($records->isEmpty())
        {
            DailyTimeRecord::create(['user_id' => auth()->id(), 'date' => now(), 'time_in_am' => now()]);
        }
        else
        {
            $record = $records->last();
            if($record['time_out_am'] == null)
            {
                $record['time_out_am'] = now();
            }
            else
            {
                if($record['time_in_pm'] == null)
                {
                    $record['time_in_pm'] = now();
                }
                else
                {
                    if($record['time_out_pm'] == null)
                    {
                        $record['time_out_pm'] = now();
                    }
                    else
                    {
                        DailyTimeRecord::create(['user_id' => auth()->id(), 'date' => now(), 'time_in_am' => now()]);
                    }
                }
            }
            $record->save();
        }
        return redirect('/');
    }
}
