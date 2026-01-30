<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\RobotResponseRequest;
use App\Services\RobotResponseService;
use App\Traits\ResponseTrait;
use Illuminate\Support\Facades\DB;

class RobotResponseController extends Controller
{
    use ResponseTrait;

    protected $robot_response_service;

    public function __construct(RobotResponseService $robot_response_service){
        $this->robot_response_service = $robot_response_service;
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(RobotResponseRequest $robot_response_request)
    {
        $result = $this->successResponse('Store Successfully');
        DB::beginTransaction();
        try {
            $data = [
                'robot_response' => $robot_response_request['robot_response'],
                'created_by' => $robot_response_request['created_by']
            ];
            $this->robot_response_service->storeRobotResponse($data);
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            $result = $this->errorResponse($e);
        }
        return $result;
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    public function showRobotResponsePythonChatbot(Request $request){
        $result = $this->successResponse('Show Successfully');
        try {
            // Define the input parameter
            $input = $request["user_input"];
            $context_set = $request["context_set"];
            // Define the command to be executed
            // Run the python code
            $command = 'cd C:\xampp\htdocs\chatbot-gui && C:\xampp\htdocs\chatbot-gui\venv\Scripts\python.exe robot_response.py "' . $input . '" "' . $context_set . '" 2>&1';

            $descriptorspec = [
                0 => ["pipe", "r"],  // stdin
                1 => ["pipe", "w"],  // stdout
                2 => ["pipe", "w"]   // stderr
            ];

            $process = proc_open($command, $descriptorspec, $pipes);

            if (is_resource($process)) {
                // Close the input pipe
                fclose($pipes[0]);

                // Read the output from the script
                $output = stream_get_contents($pipes[1]);
                fclose($pipes[1]);

                // Read any error messages
                $error = stream_get_contents($pipes[2]);
                fclose($pipes[2]);

                // Close the process
                $return_value = proc_close($process);

                // Output the results. Output robot response.
                $result['data'] = json_decode($output, true);
            }
        } catch (\Exception $e) {
            $result = $this->errorResponse($e);
        }
        return $result;
    }

    public function phpCurlTesting(){
        // The API endpoint you want to call
        $apiUrl = "localhost/section-chatbot/server/public/api/user-profile?employee_id=210392&sessiontokencode=537d8b9fcb3ce2c06db9c5c57c54948f";
        // Initialize a cURL session
        $ch = curl_init();
        // Set the URL for the cURL session
        curl_setopt($ch, CURLOPT_URL, $apiUrl);

        curl_setopt($ch, CURLOPT_POST, true);
        // Set the option to return the transfer as a string
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

        $response = curl_exec($ch);
        // Check for errors
        if (curl_errno($ch)) {
            return curl_error($ch);
        } else {
            // Decode the JSON response
            $data = json_decode($response, true);

            // Output the data (for example, print it)
            return $data;
        }
        // Close the cURL session
        curl_close($ch);
    }
}
