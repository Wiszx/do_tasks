<?php

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

if (!function_exists('set_user_id')) {
    function set_user_id($userId)
    {
        $request = service('request');
        $request->userId = $userId;
    }
}

if (!function_exists('get_user_id')) {
    function get_user_id()
    {
        $request = service('request');

        // Cache
        if (isset($request->userId)) {
            return $request->userId;
        }

        $authHeader = $request->getHeaderLine('Authorization');
        if (!preg_match('/Bearer\s(\S+)/', $authHeader, $matches)) {
            return null;
        }

        $token = $matches[1];

        // 1. Blacklist check
        $blacklistModel = model(\App\Models\BlacklistModel::class);
        if ($blacklistModel->isBlacklisted($token)) {
            log_message('warning', 'Token BLACKLISTED: ' . substr($token, 0, 20));
            return null;
        }

        $key = getenv('JWT_SECRET') ?: 'your_secret_key_change_this';

        try {
            $decoded = JWT::decode($token, new Key($key, 'HS256'));
            $userId = property_exists($decoded, 'uid') ? $decoded->uid : null;
        } catch (\Exception $e) {
            log_message('error', 'JWT decode failed: ' . $e->getMessage());
            return null;
        }

        if (!$userId) {
            return null;
        }

        // 2. is_login check
        $userModel = model(\App\Models\UserModel::class);
        $user = $userModel->select('is_login')->find($userId);

        if (!$user || $user['is_login'] != 1) {
            log_message('warning', 'Session invalid (is_login=0) for user ' . $userId);
            return null;
        }

        // Cache & return
        $request->userId = $userId;
        return $userId;
    }
}
