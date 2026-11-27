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
    public function timeIn()
    {
        $morning = Carbon::parse('06:00:00');
        $afternoon = Carbon::parse('12:00:00');
        $evening = Carbon::parse('18:00:00');
        $records = DailyTimeRecord::where('user_id', auth()->id())->orderBy('date', 'asc')->get();
        if($records->isEmpty())
        {
            $record = ['user_id' => auth()->id(), 'date' => now()];
            if(now() >= $morning && now() < $afternoon){$record['time_in_am'] = now();}
            if(now() >= $afternoon && now() < $evening){$record['time_in_pm'] = now();}
            if(now() >= $morning && now() < $evening){DailyTimeRecord::create($record);}
        }
        else
        {
            if($records->last()->date == now()->format('Y-m-d'))
            {
                $record = $records->last();
                if(now() >= $morning && now() < $afternoon){if($record['time_in_am'] == null){$record['time_in_am'] = now();}}
                if(now() >= $afternoon && now() < $evening){if($record['time_in_pm'] == null){$record['time_in_pm'] = now();}}
                $record->save();
            }
            else
            {
                $record = ['user_id' => auth()->id(), 'date' => now()];
                if(now() >= $morning && now() < $afternoon){$record['time_in_am'] = now();}
                if(now() >= $afternoon && now() < $evening){$record['time_in_pm'] = now();}
                if(now() >= $morning && now() < $evening){DailyTimeRecord::create($record);}
            }
        }
        return redirect('/');
    }
    public function timeOut()
    {
        $morning = Carbon::parse('06:00:00');
        $afternoon = Carbon::parse('12:00:00');
        $evening = Carbon::parse('18:00:00');
        $records = DailyTimeRecord::where('user_id', auth()->id())->orderBy('date', 'asc')->get();
        if($records->isNotEmpty())
        {
            if($records->last()->date == now()->format('Y-m-d'))
            {
                $record = $records->last();
                if(now() > $morning && now() <= $afternoon){if($record['time_in_am'] != null){if($record['time_out_am'] == null){$record['time_out_am'] = now();}}}
                if(now() > $afternoon && now() <= $evening){if($record['time_in_pm'] != null){if($record['time_out_pm'] == null){$record['time_out_pm'] = now();}}}
                $record->save();
            }
        }
        return redirect('/');
    }
}
