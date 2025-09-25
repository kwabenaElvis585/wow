<?php


namespace App\Http\Controllers;


use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\ColorPalttes;
use Illuminate\Support\Facades\Log;
use App\Models\UserInfo;
use App\Models\ClientPageSections;
use App\Models\OLDChangesLog;
use App\Models\Logo;
use App\Models\RecentChangesLog;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use \Illuminate\Database\QueryException;

class Pages extends Controller
{
    //
    public function __construct()
    {
        
    }

    public function index(){
        //to the public/home.php in the resources/views
        //return json_encode($this->viewContent());
        return view('templates.site.home',['title'=>'home','data'=>$this->viewContent()]);
    }
 

    public function viewContent()
    {
        $user = auth()->user();
        if (!$user) {
            return redirect()->route('login')->with('error', 'You must be logged in to view this content.');
        }

        $data = DB::table('client_page_sections')
            ->join('page_sections', 'client_page_sections.page_section_id', '=', 'page_sections.id')
            ->join('pages', 'page_sections.page_id', '=', 'pages.id')
            ->where('client_page_sections.user_id', $user->id)
            ->where('client_page_sections.id', '!=', 5)
            ->where('page_sections.id', '!=', 5)
            ->select(
                'client_page_sections.*',
                'page_sections.section as section',
                'page_sections.id as page_section_id',
                'pages.page_name as page_name',
                'pages.id as page_id'
            )
            ->get();

        return $data;
    }
    public function login(){
           return view('templates.site.login',['title'=>'login']);
    }

    public function registration(){
           return view('templates.site.registration',['title'=>'Client registration']);
    }

    public function storeRegistration(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'fullname' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'organisation' => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            return redirect()->route('registration')
                        ->withErrors($validator)
                        ->withInput();
        }

        try {
            DB::transaction(function () use ($request) {
                // Create the user
                $user = User::create([
                    'name' => $request->fullname,
                    'email' => $request->email,
                    'password' => Hash::make($request->password),
                ]);
    
                // Create a Sanctum token for the new user
                $token = $user->createToken('auth_token')->plainTextToken;

                // Create the user info with the organisation
                UserInfo::create([
                    'user_id' => $user->id,
                    'organisation' => $request->organisation,
                    'urls' => Str::slug($request->organisation)
                ]);
            });
        } catch (QueryException $e) {
            // Log the error and redirect back with a generic error message
            // Log::error($e->getMessage());
            Log::error('Registration Database Error: '.$e->getMessage());

            // Check for the specific "driver not found" error to give a better message.
            if (str_contains($e->getMessage(), 'could not find driver')) {
                return redirect()->route('registration')->with('error', 'Server configuration error: Database driver not found.')->withInput();
            }
            return redirect()->route('registration')->with('error', 'An error occurred during registration. Please try again.')->withInput();
        } catch (\Exception $e) {
            Log::error('An unexpected error occurred during registration: '.$e->getMessage());
            return redirect()->route('registration')->with('error', 'An unexpected error occurred. Please try again.')->withInput();
        }

        return redirect()->route('login')->with('success', 'Registration successful! Please log in.');
    }

    public function authenticate(Request $request)
    {
        // Validate the login credentials
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        // Attempt to authenticate the user
        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            // Authentication passed...
            $request->session()->regenerate();

            // Retrieve the authenticated user
            $user = Auth::user();

            // Generate a Sanctum token for the user
            // This token can be used for API authentication or stored for specific web-based needs.
            $token = $user->createToken('person_access_token')->plainTextToken;

            // Store the token in the session for later retrieval by middleware or other parts of the application
            $request->session()->put('person_access_token', $token);

            return redirect()->intended('/')->with('success', 'You have successfully logged in!');
        }

        // Authentication failed...
        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->withInput();
    }

    public function logo(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        // Upload the file and get the filename
        $imageName = $this->uploadLogo($request);

        $logo = Logo::create([
            'file_name' => $imageName,
            'user_id' => auth()->id(),
        ]);

        return redirect()->back()->with('success', 'Logo uploaded successfully!');
    }

    // Add this helper method for logo upload
    public function uploadLogo(Request $request)
    {
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time().'.'.$image->getClientOriginalExtension();
            $image->move(public_path('uploads'), $imageName);
            return $imageName;
        }
        return null;
    }
    public function trackViews(){
        
    }
     
    public function client($organization_url)
    {
        // Find the user_id for this organization url
        $userInfo =UserInfo::where('urls', $organization_url)->first();
        if (!$userInfo) {
            return response()->view('templates.site.404', [], 404);
        }
        $userId = $userInfo->user_id;

        $data = DB::table('client_page_sections')
            ->join('page_sections', 'client_page_sections.page_section_id', '=', 'page_sections.id')
            ->join('pages', 'page_sections.page_id', '=', 'pages.id')
            ->where('client_page_sections.user_id', $userId)
            ->select(
                'client_page_sections.*',
                'page_sections.section as section',
                'page_sections.id as page_section_id',
                'pages.page_name as page_name',
                'pages.id as page_id'
            )
            ->get();
        // Collect visitor info
        $ip = request()->ip();
        $url = request()->fullUrl();
        $agent = request()->header('User-Agent');
        $timestamp = now();
    $this->trackVisitor($url, $ip, $timestamp, $agent, $userId);
        return view('templates.site.home', [
            'title' => 'home',
            'data' => $data
        ]);
    }
    public function getDesignPalletes()
    {
        $colors = ColorPalttes::all(['color_name', 'code']);
        return response()->json($colors);
    }
    public function trackVisitor($url, $ip, $timestamp, $agent, $userId) {
        DB::table('visitors')->insert([
            'visitor_ip' => $ip,
            'timestamp' => $timestamp,
            'page_visited' => $url,
            'user_agent' => $agent,
            'user_id' => $userId,
        ]);
    }
    public function dashboard()
    {
        return view('templates.site.dashboard', ['title' => 'Dashboard']);
    }

    public function versionhistory()
    {
        $user = auth()->user();
        if (!$user) {
            return redirect()->route('login');
        }
        // Get all client_page_sections for this user
        $clientSections = ClientPageSections::where('user_id', $user->id)->get();
        $versions = [];
        foreach ($clientSections as $section) {
            $versionKey = 'v.0.1.' . $section->id;
            // Get all old and recent changes for this section
            $oldLogs = OLDChangesLog::where('user_id', $user->id)
                ->where('page_section_id', $section->page_section_id)
                ->get();
            $recentLogs = RecentChangesLog::where('user_id', $user->id)
                ->where('page_section_id', $section->page_section_id)
                ->get();
            $versions[$versionKey] = [
                'client_section' => $section,
                'old_logs' => $oldLogs,
                'recent_logs' => $recentLogs,
            ];
        }
        return view('templates.site.versionhistory', [
            'title' => 'Version History',
            'versions' => $versions
        ]);
    }
}
