<?php

/**
 * Helper Functions untuk Auth Admin
 * 
 * Gunakan di blade templates:
 * @if (adminAuthenticated())
 * @if (isAdminUser())
 * @if (adminUser())
 */

if (!function_exists('adminAuthenticated')) {
    /**
     * Check if admin is authenticated
     * 
     * @return bool
     */
    function adminAuthenticated() {
        return auth('admin')->check();
    }
}

if (!function_exists('isAdminUser')) {
    /**
     * Alias untuk adminAuthenticated()
     * 
     * @return bool
     */
    function isAdminUser() {
        return adminAuthenticated();
    }
}

if (!function_exists('adminUser')) {
    /**
     * Get authenticated admin user
     * 
     * @return \App\Models\Admin|null
     */
    function adminUser() {
        return auth('admin')->user();
    }
}

if (!function_exists('currentAdmin')) {
    /**
     * Alias untuk adminUser()
     * 
     * @return \App\Models\Admin|null
     */
    function currentAdmin() {
        return adminUser();
    }
}

if (!function_exists('adminId')) {
    /**
     * Get authenticated admin ID
     * 
     * @return int|null
     */
    function adminId() {
        return auth('admin')->id();
    }
}

if (!function_exists('adminLogout')) {
    /**
     * Logout admin
     * 
     * @return void
     */
    function adminLogout() {
        auth('admin')->logout();
    }
}
