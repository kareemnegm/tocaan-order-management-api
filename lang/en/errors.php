<?php

return [
    'order' => [
        'not_found' => 'Order not found',
        'cannot_update_with_payments' => 'Cannot update order because it has associated payments',
        'cannot_delete_with_payments' => 'Cannot delete order because it has associated payments',
        'invalid_status' => 'Invalid status. Must be: pending, confirmed, or cancelled',
        'create_failed' => 'Failed to create order',
        'update_failed' => 'Failed to update order',
        'delete_failed' => 'Failed to delete order',
    ],
    'payment' => [
        'not_found' => 'Payment not found',
        'order_not_found' => 'Order not found',
        'order_not_confirmed' => 'Payments can only be processed for orders in confirmed status',
        'order_already_paid' => 'This order already has a successful payment and cannot be paid again',
        'gateway_not_available' => 'Payment gateway is not available',
        'gateway_not_found' => 'Payment gateway not found',
        'gateway_not_active' => 'Payment gateway is not active',
        'gateway_class_not_found' => 'Payment gateway class :class not found',
        'gateway_invalid_interface' => 'Class :class must implement PaymentGatewayInterface',
        'gateway_invalid_instance' => 'Gateway instance must implement PaymentGatewayInterface',
        'gateway_creation_failed' => 'Failed to create payment gateway: :error',
        'processing_failed' => 'Payment processing failed',
    ],
    'auth' => [
        'invalid_credentials' => 'Invalid email or password',
        'registration_failed' => 'Registration failed',
        'login_failed' => 'Login failed',
        'logout_failed' => 'Failed to logout',
        'token_refresh_failed' => 'Failed to refresh token',
        'get_user_failed' => 'Failed to get user information',
    ],
    'common' => [
        'validation_failed' => 'Validation failed',
        'unauthenticated' => 'Unauthenticated',
        'resource_not_found' => 'Resource not found',
        'generic_error' => 'An error occurred while processing your request',
    ],
];
