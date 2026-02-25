<?php

namespace App\Http\Controllers;

use App\Models\JobApplication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class JobApplicationController extends Controller
{
    public function index(){
        $applications = auth()->user()->jobApplications()->with('job')->get();
        return response()->json($applications);
    }

    public function store(Request $request){
        $validator = Validator::make($request->all(),[
            "company_name" => "required|string",
            "job_title" => "required|string",
            "job_description" => "required|string",
            "status" => "required|in:applied,interview,offered,rejected",
            "application_date" => "nullable|date",
            "match_score" => "nullable|numeric|min:0|max:100"

        ]);
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $application = auth()->user()->jobApplications()->create($validator->validated());

        return response()->json($application, 201);
    }
    public function show(JobApplication $jobApplication){
        $this->authorize('view', $jobApplication);
        return response()->json($jobApplication);
    }

    public function update(Request $request, JobApplication $jobApplication)
    {
        $this->authorize('update', $jobApplication);

        $validator = Validator::make($request->all(), [
            'company_name' => 'sometimes|required|string|max:255',
            'job_title' => 'sometimes|required|string|max:255',
            'job_description' => 'sometimes|required|string',
            'status' => 'sometimes|in:pending,applied,interview,offer,rejected',
            'application_date' => 'sometimes|date',
            'match_score' => 'sometimes|numeric|min:0|max:100'
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $jobApplication->update($validator->validated());

        return response()->json($jobApplication);
    }


    public function destroy(JobApplication $jobApplication)
    {
        $this->authorize('delete', $jobApplication);

        $jobApplication->delete();
        return response()->json(['message' => 'Application deleted successfully']);
    }
}
}
