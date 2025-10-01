<?php

return [
    'page' => [
        'index' => [
            'title' => 'Agencies',
            'subtitle' => 'Monitor partner performance, referral relationships, and wallet balances.',
        ],
    ],

    'buttons' => [
        'add' => 'Add Agency',
        'apply_filters' => 'Apply Filters',
        'reset_filters' => 'Reset',
        'view' => 'View',
        'edit' => 'Edit',
        'delete' => 'Delete',
        'activate' => 'Activate',
        'deactivate' => 'Deactivate',
        'approve' => 'Approve',
    ],

    'stats' => [
        'total' => 'Total',
        'active' => 'Active',
        'approved' => 'Approved',
        'with_debt' => 'With Debt',
    ],

    'filters' => [
        'search_label' => 'Search',
        'search_placeholder' => 'Search by agency name, owner, or referrer code',
        'status_label' => 'Status',
        'status_all' => 'All',
        'status_active' => 'Active',
        'status_inactive' => 'Inactive',
        'approval_label' => 'Approval',
        'approval_all' => 'All',
        'approval_approved' => 'Approved',
        'approval_pending' => 'Pending',
        'borrow_label' => 'Borrowing',
        'borrow_all' => 'All',
        'borrow_can' => 'Can borrow',
        'borrow_cannot' => 'Cannot borrow',
        'owner_label' => 'Owner',
        'owner_all' => 'All owners',
        'referrer_label' => 'Referrer Agency',
        'referrer_all' => 'All referrers',
        'per_page' => 'Per Page',
    ],

    'table' => [
        'columns' => [
            'agency' => 'Agency',
            'owner' => 'Owner',
            'referral' => 'Referral',
            'commission' => 'Commission %',
            'debt' => 'Debt',
            'status' => 'Status',
            'created' => 'Created',
            'actions' => 'Actions',
        ],
        'rows' => [
            'debt_label' => 'Debt:',
            'limit_label' => 'Limit:',
        ],
        'badges' => [
            'credit_enabled' => 'Credit enabled',
            'active' => 'Active',
            'inactive' => 'Inactive',
            'approved' => 'Approved',
            'pending' => 'Pending',
        ],
        'meta' => [
            'showing' => 'Showing :count agency|Showing :count agencies',
        ],
        'empty' => [
            'title' => 'No agencies found',
            'description' => 'Try adjusting your filters or create a new agency to get started.',
            'cta' => 'Add Agency',
        ],
    ],

    'status' => [
        'active' => 'Active',
        'inactive' => 'Inactive',
        'approved' => 'Approved',
        'pending' => 'Pending',
        'can_borrow' => 'Can borrow',
        'cannot_borrow' => 'Cannot borrow',
    ],

    'messages' => [
        'delete_confirm' => 'Are you sure you want to delete this agency?',
        'delete_success' => 'Agency deleted successfully.',
        'delete_error' => 'Cannot delete agency with active reservations.',
        'create_success' => 'Agency created successfully.',
        'create_error' => 'Failed to create agency.',
        'update_success' => 'Agency updated successfully.',
        'update_error' => 'Failed to update agency.',
        'status_success' => 'Agency status updated successfully.',
        'status_error' => 'Failed to update agency status.',
        'approve_success' => 'Agency approved successfully.',
        'approve_error' => 'Failed to approve agency.',
        'complete_company_profile' => 'Please complete your company profile before proceeding.',
    ],

    'wallet' => [
        'title' => 'Wallet',
        'transactions' => 'Transactions',
        'type' => 'Type',
        'amount' => 'Amount',
        'description' => 'Description',
        'date' => 'Date',
    ],

    'referrals' => [
        'title' => 'Referrals',
        'your_referral_code' => 'Your referral code',
        'registered_with_code' => 'Registered with your code',
    ],

    'settings' => [
        'company' => 'Company Settings',
    ],

    'fields' => [
        'name' => 'Name',
        'commission_rate' => 'Commission Rate (%)',
        'debt_limit' => 'Debt Limit',
        'current_debt' => 'Current Debt',
        'available_credit' => 'Available Credit',
        'payment_period' => 'Payment Period (days)',
        'can_borrow' => 'Can Borrow',
    ],
];
