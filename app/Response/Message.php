<?php
namespace App\Response;

class Message
{
    //STATUS CODES
    const CREATED_STATUS = 201;
    const UNPROCESS_STATUS = 422;
    const DATA_NOT_FOUND = 404;
    const SUCESS_STATUS = 200;
    const DENIED_STATUS = 403;
    const CUT_OFF_STATUS = 409;

    //CRUD OPERATION
    const SAVE = "Data has been save sucessfully";
    const UPDATE = "Data has been updated sucessfully";
    const DISPLAY = "Data has been display sucessfully";
    const IMPORT = "Data has been imported sucessfully";

    const TRANSACTION_APPROVE = "Transaction successfully approved.";
    const TRANSACTION_RETURN = "Transaction successfully return.";
    const TRANSACTION_SERVE = "Transaction successfully serve.";
    const TRANSACTION_CANCEL = "Transaction successfully cancel.";
    const TRANSACTION_REJECT = "Transaction successfully reject.";
    const TRANSACTION_POSTED = "Transaction successfully posted.";

    //SOFT DELETE
    const ARCHIVE_STATUS = "Successfully archived.";
    const RESTORE_STATUS = "Successfully restored.";
    const RETURN_ORDER = "Successfully return.";
    //ACCOUNT RESPONSE
    const INVALID_RESPONSE = "The provided credentials are incorrect.";
    const CHANGE_PASSWORD = "Password successfully changed.";
    const LOGIN_USER = "Log-in successfully.";
    const LOGOUT_USER = "Log-out successfully.";

    // DISPLAY ERRORS
    const NOT_FOUND = "Data not found.";
    const APPROVER_NOT_FOUND = "No approvers yet please contact system support.";
    const NOT_APPROVER = "Your account is not approvers yet please contact system support.";
    //VALIDATION
    const SINGLE_VALIDATION = "Data has been validated.";
    const INVALID_ACTION = "Invalid action.";
    const INVALID_UPDATE = "Unable to update this transaction is already approved.";
    const INVALID_UPDATE_SERVE = "Unable to update this transaction is already served.";
    const INVALID_CANCEL = "Unable to cancel this transaction is already served.";
    const INVALID_UPDATE_REPORT = "Unable to update this transaction is not approved.";
    const NEW_PASSWORD = "Please change your password.";
    const EXISTS = "Data already exists.";
    const ACCESS_DENIED = "You do not have permission.";
    const CUT_OFF = "Cut off reach.";
    const RUSH = "Rush field is required.";
    const DATA_EXPORT = "Data has been exported successfully.";
    const DATA_SYNC = "Data has been sync successfully.";
    const DATA_SYNC_ERROR = "Data sync failed please contact support.";

    const MISSING_HASHTAG = "Missing hashtag.";

    const NO_CHANGES = "No changes detected.";
}
