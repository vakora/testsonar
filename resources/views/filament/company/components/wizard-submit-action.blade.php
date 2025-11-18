<div class="wizard-actions-container">
    <div class="flex items-center justify-between pt-6 border-t border-gray-200 dark:border-gray-700">
        <!-- Previous Step Button -->
        <div class="flex space-x-2 rtl:space-x-reverse">
            <x-filament::button type="button" color="gray" size="lg" wire:click="previousStep"
                class="wizard-nav-btn wizard-prev-btn" :disabled="$this->isFirstStep()">
                <x-heroicon-o-arrow-right class="w-5 h-5 ml-2 rtl:ml-0 rtl:mr-2" />
                مرحله قبل
            </x-filament::button>
        </div>

        <!-- Step Indicator -->
        <div class="items-center hidden space-x-2 md:flex rtl:space-x-reverse">
            <span class="text-sm text-gray-500 dark:text-gray-400">
                مرحله {{ $this->getCurrentStep() }} از {{ $this->getTotalSteps() }}
            </span>
        </div>

        <!-- Next/Submit Buttons -->
        <div class="flex space-x-2 rtl:space-x-reverse">
            @if (!$this->isLastStep())
                <x-filament::button type="button" size="lg" wire:click="nextStep"
                    class="wizard-nav-btn wizard-next-btn">
                    مرحله بعد
                    <x-heroicon-o-arrow-left class="w-5 h-5 mr-2 rtl:mr-0 rtl:ml-2" />
                </x-filament::button>
            @else
                <x-filament::button type="submit" color="success" size="lg" class="wizard-submit-btn"
                    :loading="$this->isCreating">
                    <x-heroicon-o-check class="w-5 h-5 ml-2 rtl:ml-0 rtl:mr-2" />
                    ثبت شرکت
                </x-filament::button>
            @endif
        </div>
    </div>
</div>

<style>
    .wizard-actions-container {
        background: white;
        border-radius: 8px;
        padding: 1rem;
        margin-top: 1rem;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
    }

    .dark .wizard-actions-container {
        background: rgb(31 41 55);
    }

    .wizard-nav-btn {
        transition: all 0.3s ease;
        font-weight: 600;
        min-width: 120px;
    }

    .wizard-nav-btn:hover:not(:disabled) {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15);
    }

    .wizard-prev-btn {
        background: linear-gradient(135deg, #6b7280 0%, #4b5563 100%);
        border: none;
        color: white;
    }

    .wizard-prev-btn:hover:not(:disabled) {
        background: linear-gradient(135deg, #4b5563 0%, #374151 100%);
    }

    .wizard-next-btn {
        background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
        border: none;
        color: white;
    }

    .wizard-next-btn:hover {
        background: linear-gradient(135deg, #1d4ed8 0%, #1e40af 100%);
        box-shadow: 0 6px 20px rgba(59, 130, 246, 0.4);
    }

    .wizard-submit-btn {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        border: none;
        color: white;
        font-weight: 700;
        min-width: 140px;
        position: relative;
        overflow: hidden;
    }

    .wizard-submit-btn:hover {
        background: linear-gradient(135deg, #059669 0%, #047857 100%);
        box-shadow: 0 6px 20px rgba(16, 185, 129, 0.4);
        transform: translateY(-2px);
    }

    .wizard-submit-btn:before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
        transition: left 0.5s;
    }

    .wizard-submit-btn:hover:before {
        left: 100%;
    }

    .wizard-nav-btn:disabled {
        opacity: 0.5;
        cursor: not-allowed;
        transform: none !important;
        box-shadow: none !important;
    }

    /* Loading state */
    .wizard-submit-btn[data-loading] {
        pointer-events: none;
    }

    /* Responsive adjustments */
    @media (max-width: 640px) {
        .wizard-actions-container .flex {
            flex-direction: column;
            gap: 1rem;
        }

        .wizard-nav-btn {
            width: 100%;
            justify-content: center;
        }
    }
</style>
