<?php

namespace App\PaymentGateways\Factory;

use App\PaymentGateways\Interfaces\PaymentGatewayInterface;
use App\Repositories\Interfaces\PaymentGatewayRepositoryInterface;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class PaymentGatewayFactory
{
    /**
     * PaymentGatewayFactory constructor.
     *
     * @param PaymentGatewayRepositoryInterface $gatewayRepository
     */
    public function __construct(
        private PaymentGatewayRepositoryInterface $gatewayRepository
    ) {
    }

    /**
     * Create a payment gateway instance by ID.
     *
     * @param int $gatewayId
     * @return PaymentGatewayInterface
     * @throws ModelNotFoundException|ValidationException
     */
    public function create(int $gatewayId): PaymentGatewayInterface
    {
        $gatewayModel = $this->gatewayRepository->findById($gatewayId);

        if (!$gatewayModel) {
            throw new ModelNotFoundException(__('errors.payment.gateway_not_found'));
        }

        if (!$gatewayModel->is_active) {
            throw ValidationException::withMessages(['message' => __('errors.payment.gateway_not_active')]);
        }

        $className = $gatewayModel->class_name;

        if (!class_exists($className)) {
            throw ValidationException::withMessages(['message' => __('errors.payment.gateway_class_not_found', ['class' => $className])]);
        }

        if (!is_subclass_of($className, PaymentGatewayInterface::class)) {
            throw ValidationException::withMessages(['message' => __('errors.payment.gateway_invalid_interface', ['class' => $className])]);
        }

        try {
            $gateway = new $className($gatewayModel->getConfig());

            if (!$gateway instanceof PaymentGatewayInterface) {
                throw ValidationException::withMessages(['message' => __('errors.payment.gateway_invalid_instance')]);
            }

            return $gateway;
        } catch (ValidationException $e) {
            // Re-throw validation exceptions as-is
            throw $e;
        } catch (\Exception $e) {
            Log::error("Failed to create payment gateway: " . $e->getMessage(), [
                'gateway_id' => $gatewayId,
                'class_name' => $className,
            ]);

            throw ValidationException::withMessages(['message' => __('errors.payment.gateway_creation_failed', ['error' => $e->getMessage()])]);
        }
    }

    /**
     * Create a payment gateway instance by class name.
     *
     * @param string $className
     * @return PaymentGatewayInterface
     * @throws ModelNotFoundException|ValidationException
     */
    public function createByClassName(string $className): PaymentGatewayInterface
    {
        $gatewayModel = $this->gatewayRepository->findByClassName($className);

        if (!$gatewayModel) {
            throw new ModelNotFoundException(__('errors.payment.gateway_not_found'));
        }

        return $this->create($gatewayModel->id);
    }
}
