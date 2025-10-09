<?php

if (!function_exists('api_response')) {
    /**
     * Standart api response structure.
     * Please use this method when returns api response
     *
     * @param int $code
     * @param string $message
     * @param mixed $data
     * @param mixed $errors
     * @param array $headers
     *
     * @return \Illuminate\Http\JsonResponse
     */
    function api_response($code = 200, $message = 'OK', $data = null, $errors = null, $headers = [])
    {
        return response()->json([
            'success' => $code >= 200 && $code < 300,
            'message' => $message,
            'data' => $data,
            'errors' => $errors
        ], $code, $headers);
    }
}


if (!function_exists('get_date_format')) {
    /**
     * Convert to correct sql format date
     *
     * @param  string $date
     * @return string
     */
    function get_date_format($date)
    {
        return date('Y-m-d h:i:s', strtotime($date));
    }
}

if (!function_exists('public_path')) {

    /**
     * Return the path to public dir
     * @param null $path
     * @return string
     */
    function public_path($path = null)
    {
        return rtrim(app()->basePath('public/' . $path), '/');
    }
}

if (!function_exists('get_unique_url_files')) {
    /**
     * Return unique url files that merged from server and request
     * @param array $attachments
     * @param array $existing_file
     * @return string
     */
    function get_unique_url_files($attachments, $existing_file = null)
    {
        $unique_url_files = [];

        foreach ($attachments as $attachment) {
            $attachment->move(public_path('upload'), $attachment->getClientOriginalName());
            $filename = env('APP_URL') . DIRECTORY_SEPARATOR . 'upload' . DIRECTORY_SEPARATOR . $attachment->getClientOriginalName();

            if (empty($existing_file)) {
                array_push($unique_url_files, $filename);
            } else {
                if (!in_array($filename, $existing_file)) {
                    array_push($unique_url_files, $filename);
                }
            }
        }

        $unique_url_files = array_merge($existing_file ?? [], $unique_url_files);
        return implode(',', $unique_url_files);
    }
}

if (!function_exists('random_string')) {
    /**
     * Return unique url files that merged from server and request
     * @param int $length
     * @return string
     */
    function random_string($length = 16)
    {
        $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $charactersLength = strlen($characters);
        $randomString = '';
        for ($i = 0; $i < $length; $i++) {
            $randomString .= $characters[rand(0, $charactersLength - 1)];
        }
        return $randomString;
    }
}

if (!function_exists('reset_password_link')) {
    /**
     * Return unique url files that merged from server and request
     * @param string $token
     * @return string
     */
    function reset_password_link($token)
    {
        return config('auth.reset_password_link') . '?token=' . $token;
    }
}

if (!function_exists('get_column_name_sql_regex')) {
    function get_column_name_sql_regex($message)
    {
        preg_match("/Duplicate entry '(.*?)' for key '(.*?)'/", $message, $matches);
        return $matches[2];
    }
}

if (!function_exists('link_verification_change_email')) {
    function link_verification_change_email($token)
    {
        return config('auth.change_email_link') . '?token=' . $token;
    }
}

if (!function_exists('get_link_redirect_reset_password')) {
    function get_link_redirect_reset_password($token)
    {
        return config('auth.callback_redirect_reset_password') . '?token=' . $token;
    }
}

if (!function_exists('rupiah_format')) {
    function rupiah_format($nilai)
    {
        $nilai_format = number_format($nilai, 0, ',', '.');
        return "Rp " . $nilai_format;
    }
}

/**
 * Return fix collection of collection
 * @param int $length
 * @return \App\Supports\Collection
 */
if (!function_exists('fix_collection')) {
    function fix_collection($collection)
    {
        $collection = collect($collection);
        $result = json_decode($collection->toJson());
        $result = collect($result);
        return $result;
    }
}

if (!function_exists('getModelForGuard')) {
    /**
     * @return string|null
     */
    function getModelForGuard(string $guard)
    {
        return collect(config('auth.guards'))
            ->map(fn($guard) => isset ($guard['provider']) ? config("auth.providers.{$guard['provider']}.model") : null)
            ->get($guard);
    }
}

if (!function_exists('setPermissionsTeamId')) {
    /**
     * @param  int|string|\Illuminate\Database\Eloquent\Model  $id
     */
    function setPermissionsTeamId($id)
    {
        app(\Spatie\Permission\PermissionRegistrar::class)->setPermissionsTeamId($id);
    }
}

if (!function_exists('getPermissionsTeamId')) {
    /**
     * @return int|string
     */
    function getPermissionsTeamId()
    {
        return app(\Spatie\Permission\PermissionRegistrar::class)->getPermissionsTeamId();
    }
}

if (!function_exists('__config')) {
    /**
     * Get config value with default value if not exists
     * @param string $key
     * @param mixed $default
     * @return mixed
     */
    function __config($key, $default = null)
    {
        return config($key, $default);
    }
}
