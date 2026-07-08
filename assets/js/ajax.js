/**
 * Common AJAX Handler for Employee Lifecycle Module
 * Centralized AJAX calls for all modules
 */

var BASE_URL = '';

function setBaseUrl(url) {
    BASE_URL = url;
}

function ajaxRequest(url, method, data, successCallback, errorCallback) {
    method = method || 'POST';
    var xhr = new XMLHttpRequest();
    xhr.open(method, url, true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');

    xhr.onreadystatechange = function() {
        if (xhr.readyState === 4) {
            if (xhr.status >= 200 && xhr.status < 300) {
                try {
                    var response = JSON.parse(xhr.responseText);
                    if (typeof successCallback === 'function') {
                        successCallback(response);
                    }
                } catch (e) {
                    if (typeof successCallback === 'function') {
                        successCallback(xhr.responseText);
                    }
                }
            } else {
                if (typeof errorCallback === 'function') {
                    errorCallback(xhr.status, xhr.statusText);
                }
            }
        }
    };

    var params = '';
    if (typeof data === 'object' && data !== null) {
        var parts = [];
        for (var key in data) {
            if (data.hasOwnProperty(key)) {
                parts.push(encodeURIComponent(key) + '=' + encodeURIComponent(data[key]));
            }
        }
        params = parts.join('&');
    } else if (typeof data === 'string') {
        params = data;
    }

    xhr.send(params);
}

function loadEmployee(employeeId, callback) {
    ajaxRequest(BASE_URL + '/actions/ajax_handler.php', 'POST',
        { action: 'load_employee', employee_id: employeeId },
        function(response) {
            if (response.success && typeof callback === 'function') {
                callback(response.data);
            } else if (!response.success) {
                console.error('Error loading employee:', response.message);
            }
        },
        function(status, text) {
            console.error('AJAX Error:', status, text);
        }
    );
}

function loadProbation(probationId, callback) {
    ajaxRequest(BASE_URL + '/actions/ajax_handler.php', 'POST',
        { action: 'load_probation', probation_id: probationId },
        function(response) {
            if (response.success && typeof callback === 'function') {
                callback(response.data);
            }
        }
    );
}

function loadCategoriesAndQuestions(callback) {
    ajaxRequest(BASE_URL + '/actions/ajax_handler.php', 'POST',
        { action: 'load_categories' },
        function(response) {
            if (response.success && typeof callback === 'function') {
                callback(response.data);
            }
        }
    );
}

function saveAppraisal(formData, callback) {
    ajaxRequest(BASE_URL + '/actions/save_probation.php', 'POST',
        formData,
        function(response) {
            if (typeof callback === 'function') {
                callback(response);
            }
        }
    );
}

function submitAppraisal(probationId, callback) {
    ajaxRequest(BASE_URL + '/actions/save_probation.php', 'POST',
        { action: 'submit', probation_id: probationId },
        function(response) {
            if (typeof callback === 'function') {
                callback(response);
            }
        }
    );
}

function approveProbation(probationId, action, comment, callback) {
    ajaxRequest(BASE_URL + '/actions/approve_probation.php', 'POST',
        { probation_id: probationId, action: action, comment: comment },
        function(response) {
            if (typeof callback === 'function') {
                callback(response);
            }
        }
    );
}

function generateConfirmationLetter(employeeId, templateId, callback) {
    ajaxRequest(BASE_URL + '/actions/generate_confirmation.php', 'POST',
        { employee_id: employeeId, template_id: templateId },
        function(response) {
            if (typeof callback === 'function') {
                callback(response);
            }
        }
    );
}

function loadTemplates(callback) {
    ajaxRequest(BASE_URL + '/actions/ajax_handler.php', 'POST',
        { action: 'load_templates' },
        function(response) {
            if (response.success && typeof callback === 'function') {
                callback(response.data);
            }
        }
    );
}

function loadTemplateContent(templateId, callback) {
    ajaxRequest(BASE_URL + '/actions/ajax_handler.php', 'POST',
        { action: 'load_template_content', template_id: templateId },
        function(response) {
            if (response.success && typeof callback === 'function') {
                callback(response.data);
            }
        }
    );
}

function calculateScore(probationId, callback) {
    ajaxRequest(BASE_URL + '/actions/ajax_handler.php', 'POST',
        { action: 'calculate_score', probation_id: probationId },
        function(response) {
            if (response.success && typeof callback === 'function') {
                callback(response.data);
            }
        }
    );
}

function generateLetterNumber(callback) {
    ajaxRequest(BASE_URL + '/actions/ajax_handler.php', 'POST',
        { action: 'generate_letter_no' },
        function(response) {
            if (response.success && typeof callback === 'function') {
                callback(response.data);
            }
        }
    );
}

function saveTemplate(templateData, callback) {
    ajaxRequest(BASE_URL + '/actions/save_template.php', 'POST',
        templateData,
        function(response) {
            if (typeof callback === 'function') {
                callback(response);
            }
        }
    );
}

function deleteTemplate(templateId, callback) {
    ajaxRequest(BASE_URL + '/actions/save_template.php', 'POST',
        { action: 'delete', template_id: templateId },
        function(response) {
            if (typeof callback === 'function') {
                callback(response);
            }
        }
    );
}

function createEmployeeFromOffer(offerId, callback) {
    ajaxRequest(BASE_URL + '/actions/create_employee_from_offer.php', 'POST',
        { offer_id: offerId },
        function(response) {
            if (typeof callback === 'function') {
                callback(response);
            }
        }
    );
}

function sendNotification(type, recipientId, message, callback) {
    ajaxRequest(BASE_URL + '/actions/ajax_handler.php', 'POST',
        { action: 'send_notification', type: type, recipient_id: recipientId, message: message },
        function(response) {
            if (typeof callback === 'function') {
                callback(response);
            }
        }
    );
}

function updateEmployeeStatus(employeeId, newStatus, reason, callback) {
    ajaxRequest(BASE_URL + '/actions/ajax_handler.php', 'POST',
        { action: 'update_employee_status', employee_id: employeeId, new_status: newStatus, reason: reason },
        function(response) {
            if (typeof callback === 'function') {
                callback(response);
            }
        }
    );
}

function loadProbationList(status, department, callback) {
    ajaxRequest(BASE_URL + '/actions/ajax_handler.php', 'POST',
        { action: 'load_probation_list', status: status || '', department: department || '' },
        function(response) {
            if (response.success && typeof callback === 'function') {
                callback(response.data);
            }
        }
    );
}

function loadConfirmationList(status, callback) {
    ajaxRequest(BASE_URL + '/actions/ajax_handler.php', 'POST',
        { action: 'load_confirmation_list', status: status || '' },
        function(response) {
            if (response.success && typeof callback === 'function') {
                callback(response.data);
            }
        }
    );
}

function loadDashboardStats(callback) {
    ajaxRequest(BASE_URL + '/actions/ajax_handler.php', 'POST',
        { action: 'dashboard_stats' },
        function(response) {
            if (response.success && typeof callback === 'function') {
                callback(response.data);
            }
        }
    );
}

function loadNotificationCount(callback) {
    ajaxRequest(BASE_URL + '/actions/ajax_handler.php', 'POST',
        { action: 'notification_count' },
        function(response) {
            if (response.success && typeof callback === 'function') {
                callback(response.data);
            }
        }
    );
}
