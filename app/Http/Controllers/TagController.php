<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Traits\ResponseTrait;
use App\Http\Requests\TagRequest;
use App\Http\Requests\EndRobotResponseRequest;
use App\Services\TagService;
use App\Services\ResponseService;
use App\Services\SectionService;
use App\Services\PatternService;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Cache;
use App\Services\LogActivityService;
use App\Services\RatingService;
use Illuminate\Support\Facades\DB;

class TagController extends Controller
{
    use ResponseTrait;

    protected $response_service;
    protected $pattern_service;
    protected $tag_service;
    protected $section_service;
    protected $log_activity_service;
    protected $cache_employee_id;
    protected $rating_service;

    public function __construct(
        TagService $tag_service,
        ResponseService $response_service,
        PatternService $pattern_service,
        SectionService $section_service,
        LogActivityService $log_activity_service,
        RatingService $rating_service
    ){
        $this->tag_service = $tag_service;
        $this->response_service = $response_service;
        $this->pattern_service = $pattern_service;
        $this->section_service = $section_service;
        $this->log_activity_service = $log_activity_service;
        $this->cache_employee_id = Cache::get(request()->ip() . "_" . request()->bearerToken());
        $this->rating_service = $rating_service;
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $result = $this->successResponse('Load Successfully');
        try {
            $result['data'] = $this->tag_service->loadTags();
        } catch (\Exception $e) {
            $result = $this->errorResponse($e);
        }
        return $result;
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(TagRequest $tag_request)
    {
        DB::beginTransaction();

        $result = $this->successResponse('Store Successfully');
        try {
            $section = $this->section_service->showSection($tag_request['section_id']);
            $section_code = str_replace(" ", "_", preg_replace('/[^a-zA-Z0-9_ %\[\]\.\(\)%&-]/s', ' ', strtolower($section['section_code'])));
            $total_tags = count($this->tag_service->loadCountTagsPerSection($tag_request['section_id'])) + 1;
            $tag = "{$section_code}_{$total_tags}";
            $context_set = "{$tag}_context";
            $context_filter = $tag_request['context_filter'] ?? "{$section_code}_faq_context";

            $tag_data = [
                'tag' => $tag,
                // 'tag_title' => $tag_request['tag'],
                'context_set' => $context_set,
                'context_filter' => $context_filter,
                'created_by' => $tag_request['created_by'],
            ];
            $tag_id = $this->tag_service->storeTag($tag_data)->id;

            $pattern_data = [
                "tag_id" => $tag_id,
                'pattern' => $tag_request['pattern'],
                'created_by' => $tag_request['created_by'],
            ];
            $this->pattern_service->storePattern($pattern_data);

            $response_data = [
                "tag_id" => $tag_id,
                'response' => $tag_request['response'],
                'created_by' => $tag_request['created_by'],
            ];
            $this->response_service->storeResponse($response_data);

            // Save intents.json at Python Code
            // $tags = $this->tag_service->loadTags();
            // $intents = $this->loadJsonFormatIntents($tags);
            // Storage::disk('intent_json')->put('intents.json', json_encode($intents));

            // Run train.py. Training the robot using the intents json
            // $this->runTrainPython();
            DB::commit();


        } catch (\Exception $e) {
             DB::rollBack();
            $result = $this->errorResponse($e);
        }
        $this->log_activity_service->storeLogActivityPerApi($tag_request, 'Store Tag', $result['status'], $result['message'], $this->cache_employee_id);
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
    public function destroy(int $id, Request $request)
    {
        $result = $this->successResponse('Delete Successfully');
        DB::beginTransaction();
        try {
            $this->tag_service->deleteTag($id);

            DB::commit();

            // Save intents.json at Python Code
            // $tags = $this->tag_service->loadTags();
            // $intents = $this->loadJsonFormatIntents($tags);
            // Storage::disk('intent_json')->put('intents.json', json_encode($intents));

            // $this->runTrainPython();
        } catch (\Exception $e) {
            DB::rollBack();
            $result = $this->errorResponse($e);
        }
        $this->log_activity_service->storeLogActivityPerApi($request, 'Delete Tag', $result['status'], $result['message'], $this->cache_employee_id);
        return $result;
    }

    public function loadJsonFormatIntents(array $tags){
        $intent_json_file = File::get(public_path('json/intents.json'));
        $intents = json_decode($intent_json_file, true);

        // Section Select FAQ response
        $sections = $this->section_service->loadSections();

        foreach ($sections as $section) {
            $section_code = str_replace(" ", "_", preg_replace('/[^a-zA-Z0-9_ %\[\]\.\(\)%&-]/s', ' ', strtolower($section['section_code'])));
            $intents['intents'][] = [
                "id" => null,
                "tag" => "{$section_code}_faq",
                "patterns" => ["{$section['section_code']} FAQ"],
                "responses" => ["These are the {$section['section_code']} FAQs. Please make a selection below:"],
                "context_set"=> "{$section_code}_faq_context",
                "context_filter"=> ["greeting_context", "end_context"],
                "end_robot_response" => false,
                "user_input_email_sends" => null
            ];
        }


        foreach ($tags as $tag) {
            $intents['intents'][] = $tag;
        }
        return $intents;
    }
    // Run the train.py script to train the robot.
    public function runTrainPython(){
        $command = 'cd C:\xampp\htdocs\chatbot-gui && C:\xampp\htdocs\chatbot-gui\venv\Scripts\python.exe train.py 2>&1';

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

            // Output the results
            // $result['data'] = json_decode($output, true);
            // $result['output'] = $output;
        }
    }

    public function updateResponse(TagRequest $tag_request){
        $result = $this->successResponse('Update Successfully');
        DB::beginTransaction();
        try {

            $data = [
                'response' => $tag_request['response'],
                'created_by' => $tag_request['created_by'],
            ];
            $this->response_service->updateResponse($tag_request['tag_id'], $data);

            DB::commit();
            // Save intents.json at Python Code
            // $tags = $this->tag_service->loadTags();
            // $intents = $this->loadJsonFormatIntents($tags);
            // Storage::disk('intent_json')->put('intents.json', json_encode($intents));
        }
        catch (\Exception $e) {
             DB::rollBack();
            $result = $this->errorResponse($e);
        }
        $this->log_activity_service->storeLogActivityPerApi($tag_request, 'Update Tag Response', $result['status'], $result['message'], $this->cache_employee_id);
        return $result;
    }

    public function updatePattern(TagRequest $tag_request){
        $result = $this->successResponse('Update Successfully');
        DB::beginTransaction();
        try {
            $data = [
                'pattern' => $tag_request['pattern'],
                'created_by' => $tag_request['created_by'],
            ];
            $this->pattern_service->updatePattern($tag_request['tag_id'], $data);

            DB::commit();
            // Save intents.json at Python Code
            // $tags = $this->tag_service->loadTags();
            // $intents = $this->loadJsonFormatIntents($tags);
            // Storage::disk('intent_json')->put('intents.json', json_encode($intents));

            // $this->runTrainPython();
        }
        catch (\Exception $e) {
            DB::rollBack();
            $result = $this->errorResponse($e);
        }
        $this->log_activity_service->storeLogActivityPerApi($tag_request, 'Update Tag Pattern', $result['status'], $result['message'], $this->cache_employee_id);
        return $result;
    }

    public function loadTagsPerSection(Request $request){
        $result = $this->successResponse('Load Successfully');
        try {
            $section_id = $request['section_id'];
            $result['data'] = $this->tag_service->loadTagsPerSection($section_id);
        }
        catch (\Exception $e) {
            $result = $this->errorResponse($e);
        }
        return $result;
    }

    public function updateEndRobotResponseTag(EndRobotResponseRequest $end_robot_response_request){
        $result = $this->successResponse('Update Successfully');

        DB::beginTransaction();
        try {
            $tag_id = $end_robot_response_request['tag_id'];
            $data = [
                'end_robot_response' => $end_robot_response_request['end_robot_response'],
            ];
            $this->tag_service->updateTag($tag_id, $data);
            DB::commit();
        }
        catch (\Exception $e) {
            DB::rollBack();
            $result = $this->errorResponse($e);
        }
        $this->log_activity_service->storeLogActivityPerApi($end_robot_response_request, 'Update End Robot Response', $result['status'], $result['message'], $this->cache_employee_id);
        return $result;
    }

    public function updateForRecoveryTag(EndRobotResponseRequest $end_robot_response_request){
        $result = $this->successResponse('Update Successfully');
        DB::beginTransaction();
        try {
            $tag_id = $end_robot_response_request['tag_id'];
            $data = [
                'for_recovery' => $end_robot_response_request['for_recovery'],
            ];
            $this->tag_service->updateTagForRecovery($tag_id, $data);
            DB::commit();
        }
        catch (\Exception $e) {
            DB::rollBack();
            $result = $this->errorResponse($e);
        }
        $this->log_activity_service->storeLogActivityPerApi($end_robot_response_request, 'Update For Recovery Tag', $result['status'], $result['message'], $this->cache_employee_id);

        return $result;
    }

    public function loadDeletedTagsPerSection(Request $request){
        $result = $this->successResponse('Load Successfully');
        try {
            $section_code = str_replace(" ", "_", preg_replace('/[^a-zA-Z0-9_ %\[\]\.\(\)%&-]/s', ' ', strtolower($request['section_code'])));
            $section_id = $request['section_id'];
            $context_filter = "{$section_code}_faq_context";
            $result['data'] = $this->tag_service->loadDeletedTagsPerSection($section_id, $context_filter, $this->cache_employee_id);
        }
        catch (\Exception $e) {
            $result = $this->errorResponse($e);
        }
        return $result;
    }

    public function showTagDialogTree(Request $request){
        $result = $this->successResponse('Load Successfully');
        try {
            $section_id = $request['section_id'];
            $tag_id = $request['tag_id'];
            $result['data'] = $this->tag_service->showTagDialogTree($section_id, $tag_id);
        }
        catch (\Exception $e) {
            $result = $this->errorResponse($e);
        }
        return $result;
    }

    public function loadFaqs(){
        $result = $this->successResponse('Load Successfully');
        try {
            $result['data'] = $this->tag_service->loadFaqs();
        }
        catch (\Exception $e) {
            $result = $this->errorResponse($e);
        }
        return $result;
    }

    public function showFaqDialogTree(Request $request){
        $result = $this->successResponse('Load Successfully');
        try {
            $tag_id = $request['tag_id'];
            $result['data'] = $this->tag_service->showFaqDialogTree($tag_id);
        }
        catch (\Exception $e) {
            $result = $this->errorResponse($e);
        }
        return $result;
    }

    public function restoreTag(int $id){
        $result = $this->successResponse('Restore Successfully');

        DB::beginTransaction();
        try {
            $this->tag_service->restoreTag($id);
            $this->response_service->restoreTagResponse($id);
            $this->pattern_service->restoreTagPattern($id);
            $this->rating_service->restoreRating($id);

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            $result = $this->errorResponse($e);
        }
        $this->log_activity_service->storeLogActivityPerApi(request(), 'Restore Tag', $result['status'], $result['message'], $this->cache_employee_id);
        return $result;
    }

}
