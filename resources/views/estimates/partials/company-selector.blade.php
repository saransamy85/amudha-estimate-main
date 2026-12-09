@php
    $preselectedCompany = old('company', $initialCompany ?? request('company'));
    if (!in_array($preselectedCompany, ['Amudha Decors', 'Arasuvel Roofings'])) {
        $preselectedCompany = null;
    }
    $isEditMode = $isEditMode ?? false;
@endphp

<style>
    .company-choice-card {
        cursor: pointer;
        border: 2px solid #e2e8f0;
        border-radius: 14px;
        transition: all 0.22s ease;
        background: #ffffff;
        position: relative;
        overflow: hidden;
    }
    .company-choice-card:hover {
        border-color: #94a3b8;
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(15, 23, 42, 0.08);
    }
    .company-choice-input:checked + .company-choice-card.amudha-card {
        border-color: #7a1f1f;
        background: #fff8f8;
        box-shadow: 0 8px 22px rgba(122, 31, 31, 0.14);
    }
    .company-choice-input:checked + .company-choice-card.arasuvel-card {
        border-color: #0b3d75;
        background: #f4f8ff;
        box-shadow: 0 8px 22px rgba(11, 61, 117, 0.14);
    }
    .company-choice-check {
        width: 24px;
        height: 24px;
        border-radius: 50%;
        border: 2px solid #cbd5e1;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 13px;
        color: transparent;
        transition: all 0.2s ease;
        flex-shrink: 0;
    }
    .company-choice-input:checked + .company-choice-card.amudha-card .company-choice-check {
        background: #7a1f1f;
        border-color: #7a1f1f;
        color: #ffffff;
    }
    .company-choice-input:checked + .company-choice-card.arasuvel-card .company-choice-check {
        background: #0b3d75;
        border-color: #0b3d75;
        color: #ffffff;
    }
    .company-banner-thumb {
        width: 100%;
        height: 82px;
        object-fit: contain;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 4px;
    }
    .template-header-preview-box {
        border: 1px solid #cbd5e1;
        border-radius: 12px;
        background: #ffffff;
        padding: 12px;
        margin-bottom: 20px;
    }
</style>

<div class="mb-4" id="companySelectionWrapper">
    <div class="d-flex justify-content-between align-items-center mb-2 flex-wrap gap-2">
        <div>
            <h5 class="fw-bold mb-0 text-dark">
                {{ $isEditMode ? 'Estimate Company Template' : 'Step 1: Select Company Template' }}
                <span class="text-danger">*</span>
            </h5>
            <small class="text-muted">
                {{ $isEditMode ? 'Switch which company header and template this estimate uses' : 'Choose the company to load its header & estimate template before proceeding' }}
            </small>
        </div>
    </div>

    <div class="row g-3 mt-1">
        {{-- Option 1: Amudha Decors --}}
        <div class="col-md-6">
            <label class="w-100 m-0" for="company_amudha">
                <input type="radio"
                       name="company"
                       id="company_amudha"
                       value="Amudha Decors"
                       class="d-none company-choice-input"
                       {{ $preselectedCompany === 'Amudha Decors' ? 'checked' : '' }}
                       required>
                <div class="company-choice-card amudha-card p-3">
                    <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                        <div>
                            <div class="fw-bold text-dark fs-6">Amudha Decors</div>
                            <small class="text-muted d-block">GSTIN: 33AANPS2720G1ZS &bull; Build on Steel, Driven by Quality</small>
                        </div>
                        <span class="company-choice-check">&#10003;</span>
                    </div>
                    <img src="{{ asset('images/header_2.jpg') }}" alt="Amudha Decors Header" class="company-banner-thumb">
                </div>
            </label>
        </div>

        {{-- Option 2: Arasuvel Roofings --}}
        <div class="col-md-6">
            <label class="w-100 m-0" for="company_arasuvel">
                <input type="radio"
                       name="company"
                       id="company_arasuvel"
                       value="Arasuvel Roofings"
                       class="d-none company-choice-input"
                       {{ $preselectedCompany === 'Arasuvel Roofings' ? 'checked' : '' }}
                       required>
                <div class="company-choice-card arasuvel-card p-3">
                    <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                        <div>
                            <div class="fw-bold text-dark fs-6">Arasuvel Roofings</div>
                            <small class="text-muted d-block">GSTIN: 33AJAPJ6193N1ZX &bull; Roofing | Structures | Canopies</small>
                        </div>
                        <span class="company-choice-check">&#10003;</span>
                    </div>
                    <img src="{{ asset('images/arasuvel_header.jpg') }}" alt="Arasuvel Roofings Header" class="company-banner-thumb">
                </div>
            </label>
        </div>
    </div>

    @error('company')
        <div class="text-danger small mt-2 fw-semibold">{{ $message }}</div>
    @enderror

    @if(!$isEditMode)
        <div id="companyPromptBanner" class="alert alert-warning mt-3 mb-0 rounded-3 d-flex align-items-center gap-2 {{ $preselectedCompany ? 'd-none' : '' }}">
            <span><strong>Select a company above</strong> (Amudha Decors or Arasuvel Roofings) to load the estimate template and proceed.</span>
        </div>
    @endif
</div>

{{-- Active Selected Template Preview Bar --}}
<div id="selectedTemplateHeaderBox" class="template-header-preview-box {{ $preselectedCompany ? '' : 'd-none' }}">
    <div class="d-flex justify-content-between align-items-center mb-2 flex-wrap gap-2">
        <span class="badge rounded-pill px-3 py-2" id="selectedCompanyBadge" style="background: {{ $preselectedCompany === 'Arasuvel Roofings' ? '#0b3d75' : '#7a1f1f' }}; color: #fff; font-size: 0.8rem;">
            Loaded Template: <span id="selectedCompanyLabel">{{ $preselectedCompany ?? 'Amudha Decors' }}</span>
        </span>
        <small class="text-muted">Estimate header &amp; PDF will use this company letterhead</small>
    </div>
    <div class="border rounded-2 p-2 bg-white text-center">
        <img id="selectedCompanyBannerImg"
             src="{{ $preselectedCompany === 'Arasuvel Roofings' ? asset('images/arasuvel_header.jpg') : asset('images/header_2.jpg') }}"
             alt="Selected Company Header"
             style="width: 100%; max-height: 150px; object-fit: contain;">
    </div>
</div>

<script>
    (function() {
        const amudhaHeaderUrl = @json(asset('images/header_2.jpg'));
        const arasuvelHeaderUrl = @json(asset('images/arasuvel_header.jpg'));
        const isEditMode = @json($isEditMode);

        function applySelectedCompany(company) {
            const formBody = document.getElementById('estimateFormBody');
            const promptBanner = document.getElementById('companyPromptBanner');
            const previewBox = document.getElementById('selectedTemplateHeaderBox');
            const badge = document.getElementById('selectedCompanyBadge');
            const label = document.getElementById('selectedCompanyLabel');
            const img = document.getElementById('selectedCompanyBannerImg');

            if (!company) {
                if (formBody && !isEditMode) formBody.style.display = 'none';
                if (promptBanner) promptBanner.classList.remove('d-none');
                if (previewBox) previewBox.classList.add('d-none');
                return;
            }

            if (formBody) formBody.style.display = 'block';
            if (promptBanner) promptBanner.classList.add('d-none');
            if (previewBox) previewBox.classList.remove('d-none');

            if (company === 'Arasuvel Roofings') {
                if (img) img.src = arasuvelHeaderUrl;
                if (badge) badge.style.background = '#0b3d75';
                if (label) label.textContent = 'Arasuvel Roofings';
            } else {
                if (img) img.src = amudhaHeaderUrl;
                if (badge) badge.style.background = '#7a1f1f';
                if (label) label.textContent = 'Amudha Decors';
            }
        }

        document.querySelectorAll('.company-choice-input').forEach(function(radio) {
            radio.addEventListener('change', function() {
                if (this.checked) {
                    applySelectedCompany(this.value);
                }
            });
        });

        document.addEventListener('DOMContentLoaded', function() {
            const checked = document.querySelector('.company-choice-input:checked');
            if (checked) {
                applySelectedCompany(checked.value);
            } else {
                applySelectedCompany(null);
            }
        });
    })();
</script>
