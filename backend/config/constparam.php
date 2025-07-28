<?php

return [
    'errors' => [
        'USER_NOT_FOUND' => [
            'message' => 'Người dùng không tồn tại',
            'status'  => 404
        ],
        'EMAIL_ALREADY_EXISTS' => [
            'message' => 'Email đã tồn tại',
            'status'  => 400
        ],
        'LOGIN_FAILED' => [
            'message' => 'Sai email hoặc mật khẩu',
            'status'  => 422
        ],
        'UNAUTHENTICATED' => [
            'message' => 'Không xác thực',
            'status'  => 401
        ],
        'INVALID_REFRESH_TOKEN' => [
            'message' => 'Refresh token không hợp lệ hoặc đã hết hạn',
            'status'  => 400
        ],
        'USER_UPDATE_FAILED' => [
            'message' => 'Cập nhật người dùng thất bại',
            'status'  => 500
        ],
        'PASSWORD_RESET_TOKEN_INVALID' => [
            'message' => 'Password reset token không hợp lệ hoặc đã hết hạn',
            'status'  => 400,
        ],
        'CHANGE_PASSWORD_FAILED' => [
            'message' => 'Thay đổi mật khẩu thất bại',
            'status'  => 500,
        ],
        'FORBIDDEN' => [
            'message' => 'Bạn không có quyền thực hiện hành động này',
            'status'  => 403
        ],
        'FAVORITE_SERVICE_NOT_EXISTS' => [
            'message' => 'Dịch vụ không tồn tại trong danh sách yêu thích',
            'status'  => 500,
        ],
        'REVIEW_NOT_EXISTS' => [
            'message' => 'Đánh giá không tồn tại',
            'status'  => 404,
        ],
        'PROVIDER_NOT_FOUND' => [
            'message' => 'Nhà cung cấp không tồn tại',
            'status'  => 409
        ],
        'PROVIDER_PENDING_APPROVAL' => [
            'message' => 'Yêu cầu của bạn đang được xem xét. Vui lòng chờ quản trị viên phê duyệt',
            'status'  => 409
        ],
        'PROVIDER_ALREADY_REGISTERED' => [
            'message' => 'Tài khoản của bạn đã được phê duyệt làm nhà cung cấp',
            'status'  => 409
        ],
        'PROVIDER_ALREADY_REJECTED' => [
            'message' => 'Tài khoản của bạn đã bị từ chối làm nhà cung cấp',
            'status'  => 409
        ],
        'SERVICE_NOT_FOUND' => [
            'message' => 'Service not found',
            'status' => 404
        ]
    ],

    'success' => [
        'FAVORITE_SERVICE_ADDED' => [
            'message' => 'Thêm yêu thích thành công',
            'status'  => 200
        ],
        'FAVORITE_SERVICE_REMOVED' => [
            'message' => 'Xóa yêu thích thành công',
            'status'  => 200
        ],
        'FAVORITE_SERVICE_LISTED' => [
            'message' => 'Danh sách yêu thích',
            'status'  => 200
        ],
        'FAVORITE_SERVICE_EXITS' => [
            'message' => 'Dịch vụ đã được thêm vào danh sách yêu thích',
            'status'  => 400
        ],
    ],
];
