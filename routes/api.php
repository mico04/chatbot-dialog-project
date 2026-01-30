<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SectionController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\LogActivityController;
use App\Http\Controllers\EmailAddressController;
use App\Http\Controllers\RobotResponseController;
use App\Http\Controllers\DialogController;
use App\Http\Controllers\UserInputController;
use App\Http\Controllers\TagController;
use App\Http\Controllers\UserInputEmailSendController;
use App\Http\Controllers\EmployeeAuthenticationController;
use App\Http\Controllers\RatingController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EmployeeAuthorityModuleCategoryController;
use App\Http\Controllers\SendEmailController;
use App\Http\Controllers\EmployeeMasterlistController;
use App\Http\Controllers\EmployeeSysAuthorityModuleController;
use App\Http\Controllers\EmployeeSectionController;
use App\Http\Controllers\EmployerSectionEmailAddressController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


route::apiResource('sections', SectionController::class);


route::apiResource('users', UserController::class);
route::put('update-is-admin', [UserController::class, 'updateUserIsAdmin']);

route::apiResource('log-activities', LogActivityController::class);
route::get('log-activities-by-date', [LogActivityController::class, 'loadLogActivitiesByDate']);


route::apiResource('email-addresses', EmailAddressController::class);
route::get('load-required-email-addresses-per-section-sample', [EmailAddressController::class, 'loadRequiredEmailAddressesPerSection']);
route::get('load-section-email-addresses', [EmailAddressController::class, 'loadSectionEmailAddresses']);


route::apiResource('robot-responses', RobotResponseController::class);
route::get('show-robot-response-python-chatbot', [RobotResponseController::class, 'showRobotResponsePythonChatbot']);


route::apiResource('dialogs', DialogController::class);
route::get('show-user-input-sections-dialog/{section_id}', [DialogController::class, 'showUserInputSectionsDialogID']);
route::get('load-user-section-faqs', [DialogController::class, 'loadUserSectionFaqs']);

route::apiResource('user-inputs', UserInputController::class);


route::apiResource('tags', TagController::class);
route::put('update-response', [TagController::class, 'updateResponse']);
route::put('update-pattern', [TagController::class, 'updatePattern']);
route::get('load-tags-per-section', [TagController::class, 'loadTagsPerSection']);
route::patch('update-end-robot-response-tag', [TagController::class, 'updateEndRobotResponseTag']);
route::patch('update-for-recovery-tag', [TagController::class, 'updateForRecoveryTag']);
route::get('load-deleted-faqs-by-users-section', [TagController::class, 'loadDeletedTagsPerSection']);
route::get('show-tag-dialog-tree', [TagController::class, 'showTagDialogTree']);
route::get('load-faqs', [TagController::class, 'loadFaqs']);
route::get('show-faq-dialog-tree', [TagController::class, 'showFaqDialogTree']);
route::post('restore-faq/{tag_id}', [TagController::class, 'restoreTag']);

route::apiResource('user-input-email-sends', UserInputEmailSendController::class);

route::post('user-profile', [EmployeeAuthenticationController::class, 'userAuthentication'])->middleware('employee.authentication.middleware');

route::apiResource('ratings', RatingController::class);

route::get('show-dashboard', [DashboardController::class, 'showDashboard']);

route::get('show-authority-module-category/{employee_id}', [EmployeeAuthorityModuleCategoryController::class, 'showAuthorityModuleCategory']);

route::post('send/mail/{tag_id}', [SendEmailController::class, 'sendEmailResponse']);

route::get('load-employees-per-section/{section_code}', [EmployeeMasterlistController::class, 'loadEmployeesPerSection']);

route::get('show-sys-authority-module/{employee_id}', [EmployeeSysAuthorityModuleController::class, 'showSysAuthorityModule']);

route::get('load-active-employee-sections', [EmployeeSectionController::class, 'loadActiveEmployeeSections']);

route::apiResource('employer-section-email-address', EmployerSectionEmailAddressController::class);
route::get('load-required-email-addresses-per-section', [EmployerSectionEmailAddressController::class, 'loadRequiredEmployerSectionEmailAddressPerSection']);
