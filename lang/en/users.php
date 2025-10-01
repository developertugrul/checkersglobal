<?php

return [
    'page' => [
        'index' => [
            'title' => 'Users',
            'subtitle' => 'Manage system users, assignments, and access levels from a single workspace.',
        ],
        'create' => [
            'title' => 'Create User',
            'heading' => 'Create a New User',
            'subtitle' => 'Define access level, assign relationships, and invite them into the platform.',
        ],
        'edit' => [
            'title' => 'Edit User',
            'heading' => 'Update User Profile',
            'subtitle' => 'Adjust access, assignments, and credentials for :name.',
            'impersonate_title' => 'Need to impersonate?',
            'impersonate_help' => 'Add auditing utilities here to impersonate the user for troubleshooting or support. Ensure that impersonation events are logged for compliance.',
        ],
    ],

    'stats' => [
        'total' => 'Total Users',
        'active' => 'Active Users',
        'admins' => 'Admins',
        'verified' => 'Verified',
    ],

    'buttons' => [
        'add' => 'Add User',
        'back_to_list' => 'Back to list',
        'cancel' => 'Cancel',
        'create' => 'Create User',
        'save' => 'Save Changes',
        'apply_filters' => 'Apply Filters',
        'reset_filters' => 'Reset',
        'view' => 'View',
        'edit' => 'Edit',
        'delete' => 'Delete',
    ],

    'filters' => [
        'search_label' => 'Search',
        'search_placeholder' => 'Search users, emails, usernames...',
        'user_type_label' => 'User Type',
        'user_type_all' => 'All Types',
        'status_label' => 'Status',
        'status_all' => 'All Status',
        'status_active' => 'Active',
        'status_inactive' => 'Inactive',
        'admin_label' => 'Admin Only',
        'admin_all' => 'All',
        'admin_only' => 'Admins',
        'admin_non' => 'Non-admins',
        'agency_label' => 'Agency',
        'agency_all' => 'All Agencies',
        'provider_label' => 'Taxi Provider',
        'provider_all' => 'All Providers',
        'per_page' => 'Per Page',
    ],

    'table' => [
        'columns' => [
            'user' => 'User',
            'contact' => 'Contact',
            'assignments' => 'Assignments',
            'type' => 'Type',
            'status' => 'Status',
            'created' => 'Created',
            'actions' => 'Actions',
        ],
        'assignment_labels' => [
            'agency' => 'Agency',
            'provider' => 'Provider',
        ],
        'status_badges' => [
            'verified' => 'Verified',
        ],
        'meta' => [
            'id' => 'ID:',
            'showing' => 'Showing :count user|Showing :count users',
            'created_at' => 'Created',
            'updated_at' => 'Updated',
            'last_login' => 'Last Login',
        ],
        'empty' => [
            'title' => 'No users found',
            'description' => 'Try adjusting your filters or create a new user to get started.',
            'cta' => 'Add User',
        ],
    ],

    'form' => [
        'name' => 'Full Name',
        'email' => 'Email Address',
        'username' => 'Username',
        'password' => 'Password',
        'password_confirm' => 'Confirm Password',
        'new_password' => 'New Password',
        'new_password_confirm' => 'Confirm New Password',
        'user_type' => 'User Type',
        'agency' => 'Assign Agency',
        'agency_help' => 'Use this to link agency administrators or employees to their organisation.',
        'provider' => 'Assign Taxi Provider',
        'provider_help' => 'Attach dispatchers or drivers to their taxi provider to unlock provider dashboards.',
        'no_agency' => 'No agency assigned',
        'no_provider' => 'No provider assigned',
        'active_account' => [
            'title' => 'Active Account',
            'help' => 'Enable login access immediately after creation.',
            'disabled_help' => 'Disable to revoke login access without deleting the user.',
        ],
        'admin_privileges' => [
            'title' => 'Administrator Privileges',
            'help' => 'Grants access to all administrative routes and actions.',
            'extra' => 'Grant elevated permissions for platform-wide management.',
        ],
        'email_verified_at' => [
            'label' => 'Email Verified At',
            'help' => 'Set a verification timestamp or leave empty to trigger email confirmation.',
        ],
        'leave_password_blank' => 'Leave blank to keep the current password unchanged.',
    ],

    'status' => [
        'active' => 'Active',
        'inactive' => 'Inactive',
        'yes' => 'Yes',
        'no' => 'No',
        'not_recorded' => 'Not recorded',
    ],

    // Generic words used in user views without namespace
    'All Status' => 'All Status',
    'All' => 'All',
    'Per Page' => 'Per Page',
    'Name' => 'Name',
    'Email' => 'Email',
    'Type' => 'Type',
    'Status' => 'Status',
    'Created' => 'Created',
    'Actions' => 'Actions',
    'Unverified' => 'Unverified',

    'messages' => [
        'delete_confirm' => 'Are you sure you want to delete this user?',
        'create_success' => 'User created successfully.',
        'create_error' => 'Unable to create user.',
        'update_success' => 'User updated successfully.',
        'update_error' => 'Unable to update user.',
        'delete_success' => 'User deleted successfully.',
        'delete_error' => 'Unable to delete user.',
        'status_success' => 'User status updated successfully.',
        'status_error' => 'Unable to update status.',
    ],

    'user_types' => [
        'super_admin' => 'Super Admin',
        'admin' => 'Admin',
        'agency' => 'Agency',
        'provider' => 'Taxi Provider',
        'customer' => 'Customer',
        'employee' => 'Employee',
    ],
];
