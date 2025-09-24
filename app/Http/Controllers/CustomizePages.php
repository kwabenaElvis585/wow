<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;

use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use App\Models\Pages;
use App\Models\PageSections;
use App\Models\ClientPageSections;
use App\Models\RecentChangesLog;
use App\Models\OLDChangesLog;
class CustomizePages extends Controller
{
    //
    public function __construct()
    {
        
    }

    public function index()
    {

    }
    public function create(Request $request)
    {
        // Validate all input fields
        // Get authenticated user from token
        $user = auth()->user();
        if (!$user) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $validator = Validator::make($request->all(), [
            'page_name' => 'required|string|max:255',
            'section' => 'required|string|max:255',
            // 'user_id' => 'required|integer|exists:users,id', // user_id will be set from auth
            'file_image_name' => 'nullable|string',
            'color_palette' => 'nullable|string',
            'color' => 'nullable|string',
            'caption' => 'nullable|string',
            'paragraph_text' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $data = $validator->validated();
        $data['user_id'] = $user->id;

        // If image is present, upload and set file_image_name
        if ($request->hasFile('image')) {
            $data['file_image_name'] = $this->uploads($request);
        }

        // Pass data to customizePageSection
        $result = $this->customizePageSection($data);
        // If request expects JSON (API), return result, else redirect
        if ($request->expectsJson() || $request->ajax()) {
            return $result;
        }
        return redirect('/')->with('success', 'Page section customized successfully!');
    }

    public function customizePageSection($data)
    {
        $oldData = null;

        // Find or create the page
        $page = Pages::where('page_name', $data['page_name'])->first();
        if (!$page) {
            $page = Pages::create([
                'page_name' => $data['page_name'],
                // Add other required fields if necessary
            ]);
        }

        // Find or create the section (column is 'section' not 'section_name')
        $section = PageSections::where('page_id', $page->id)
            ->where('section', $data['section'] ?? null)
            ->first();
        if (!$section) {
            $section = PageSections::create([
                'page_id' => $page->id,
                'section' => $data['section'] ?? '',
            ]);
        }

        // Check if a client_page_sections record exists for this user and section
        $clientPageSection = ClientPageSections::where([
            'user_id' => $data['user_id'] ?? null,
            'page_section_id' => $section->id
        ])->first();

        if ($clientPageSection) {
            // Fetch old data before update for logging
            $oldData = $clientPageSection->toArray();

            // Update existing record
            $clientPageSection->update([
                'file_image_name' => $data['file_image_name'] ?? '',
                'background_color' => $data['color_palette'] ?? '',
                'color' => $data['color'] ?? '',
                'caption' => $data['caption'] ?? '',
                'paragraph_text' => $data['paragraph_text'] ?? '',
            ]);
        } else {

            // No existing record, so no old data to fetch

            // Prepare data for creating a new record
            $clientPageSectionData = [
                'user_id' => $data['user_id'] ?? null,
                'page_section_id' => $section->id,
                'file_image_name' => $data['file_image_name'] ?? '',
                'background_color' => $data['color_palette'] ?? '',
                'color' => $data['color'] ?? '',
                'caption' => $data['caption'] ?? '',
                'paragraph_text' => $data['paragraph_text'] ?? '',
            ];
            // Create new record
            $clientPageSection = ClientPageSections::create([
                'user_id' => $data['user_id'] ?? null,
                'page_section_id' => $section->id,
                'file_image_name' => $data['file_image_name'] ?? '',
                'background_color' => $data['color_palette'] ?? '',
                'color' => $data['color'] ?? '',
                'caption' => $data['caption'] ?? '',
                'paragraph_text' => $data['paragraph_text'] ?? '',
            ]);
        }
        
        // Log changes
        if ($oldData) {
            // Log the old data
            $this->oldChangesLog($oldData);
        }

        // Log the new data
        $this->recentChanagesLog([
            'user_id' => $data['user_id'] ?? null,
            'page_section_id' => $section->id,
            'file_image_name' => $data['file_image_name'] ?? '',
            'background_color' => $data['color_palette'] ?? '',
            'color' => $data['color'] ?? '',
            'caption' => $data['caption'] ?? '',
            'paragraph_text' => $data['paragraph_text'] ?? '',
        ]);




        return response()->json([
            'success' => true,
            'message' => 'Page section customized successfully.',
        ]);
    }
    public function store(Request $request)
    {

    }
    public function update(Request $request,$id)
    {

    }

    public function uploads(Request $request)
    {
        // Validate the request to ensure it contains an image file.
        $validator = Validator::make($request->all(), [
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        if ($request->file('image')) {
            $image = $request->file('image');
            $imageName = time().'.'.$image->getClientOriginalExtension();
            $image->move(public_path('uploads'), $imageName);
            return  $imageName;
        }
        return response()->json(['error' => 'No image file found in the request.'], 400);
    }

    public function recentChanagesLog($data)
    {
        //data contains user_id, page_section_id, file_image_name, background_color, color, caption, paragraph_text which will be collected from customizePageSection method

        $log = RecentChangesLog::create($data);
        return True;
        /*return response()->json([
            'success' => true,
            'log_id' => $log->id,
            'message' => 'Recent change logged successfully.'
        ]);*/
    }
    public function oldChangesLog($data){
           //data contains user_id, page_section_id, file_image_name, background_color, color, caption, paragraph_text which will be collected from customizePageSection method
        $log = OLDChangesLog::create($data);
        return True;
        /*return response()->json([
            'success' => true,
            'log_id' => $log->id,
            'message' => 'Recent change logged successfully.'
        ]);*/
    }
    public function preview()
    {
        
    }
}
