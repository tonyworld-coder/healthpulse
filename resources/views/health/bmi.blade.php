@extends('health.layout')
@section('title', 'Adult BMI calculator')
@section('content')
<section class="hp-page-hero"><div class="hp-container"><span class="hp-eyebrow">A TOOL FOR UNDERSTANDING</span><h1>One number.<br><span>Not your whole story.</span></h1><p>Explore body mass index (BMI), a simple screening measure for adults aged 20 and older.</p></div></section>
<section class="hp-section hp-container hp-bmi-grid"><div class="hp-form-panel"><span class="hp-eyebrow">METRIC CALCULATOR</span><h2>Calculate your BMI</h2><p class="hp-muted">Enter your height and weight. Values stay in your browser and are not submitted to this site.</p><form id="bmi-form"><div class="hp-form-row"><div class="hp-field"><label for="height">Height (cm)</label><input id="height" name="height" type="number" inputmode="decimal" min="50" max="300" step="0.1" placeholder="e.g. 170" required aria-describedby="bmi-input-note"></div><div class="hp-field"><label for="weight">Weight (kg)</label><input id="weight" name="weight" type="number" inputmode="decimal" min="10" max="700" step="0.1" placeholder="e.g. 65" required aria-describedby="bmi-input-note"></div></div><p id="bmi-input-note" class="hp-small hp-muted">Use centimetres and kilograms. Height: 50–300 cm; weight: 10–700 kg.</p><label class="hp-checkbox"><input id="adult-confirm" type="checkbox" required><span>I am aged 20 or older. I understand this is an educational screening tool, not a diagnosis.</span></label><div class="hp-actions"><button class="hp-button" type="submit">Calculate BMI <span aria-hidden="true">→</span></button><button class="hp-text-button" type="reset">Reset</button></div></form><noscript><p class="hp-alert">Enable JavaScript to use the calculator. The formula is weight in kilograms divided by height in metres squared.</p></noscript><div id="bmi-result" class="hp-bmi-result" role="status" aria-live="polite" aria-atomic="true" hidden><span class="hp-eyebrow">YOUR BMI ESTIMATE</span><strong id="bmi-value"></strong><span id="bmi-category"></span><div class="hp-bmi-gauge" id="bmi-gauge" aria-hidden="true"><span></span><span></span><span></span><span></span><b class="hp-bmi-gauge-marker">▼</b></div><div class="hp-bmi-gauge-labels" aria-hidden="true"><span>Below 18.5<strong>Underweight</strong></span><span>18.5–&lt;25<strong>Healthy weight</strong></span><span>25–&lt;30<strong>Overweight</strong></span><span>30+<strong>Obesity</strong></span></div><p class="hp-small">The marker shows your category, not a linear scale. See the full ranges and limitations alongside this tool.</p><p>This is a screening category, not a health assessment. Discuss any concerns with a qualified healthcare professional.</p></div></div>
<div class="hp-prose"><span class="hp-eyebrow">PUTTING THE NUMBER IN CONTEXT</span><h2>What does BMI tell you?</h2><p>BMI relates your weight to your height. It does not directly measure body fat or distinguish fat from muscle and bone. A single value cannot tell you how healthy you are.</p><div class="hp-bmi-ranges"><div><span>Below 18.5</span><strong>Underweight</strong></div><div><span>18.5 to below 25</span><strong>Healthy weight</strong></div><div><span>25 to below 30</span><strong>Overweight</strong></div><div><span>30 or above</span><strong>Obesity</strong></div></div><p class="hp-small">These are standard adult screening category names, not judgements about a person. Categories are calculated from the unrounded BMI.</p><h3>Important limitations</h3><ul><li>Not for children or teenagers under 20; their BMI is interpreted differently.</li><li>Not appropriate for assessing weight during pregnancy.</li><li>Muscle mass, age, ethnicity, disability, and individual circumstances can affect how useful BMI is.</li><li>A professional assessment considers more than weight and height, including medical history and other health measures.</li></ul><p class="hp-small">Reference: <a href="https://www.cdc.gov/bmi/adult-calculator/bmi-categories.html" target="_blank" rel="noopener noreferrer">CDC: Adult BMI categories (opens in a new tab)</a>. This demonstration is not endorsed by the CDC.</p></div></section>
@endsection
@push('scripts')
<script>
(() => {
    const form = document.getElementById('bmi-form');
    const result = document.getElementById('bmi-result');
    form.addEventListener('submit', event => {
        event.preventDefault();
        if (!form.reportValidity()) return;
        const height = Number(document.getElementById('height').value);
        const weight = Number(document.getElementById('weight').value);
        if (!Number.isFinite(height) || !Number.isFinite(weight) || height < 50 || height > 300 || weight < 10 || weight > 700) return;
        const bmi = weight / ((height / 100) ** 2);
        const category = bmi < 18.5 ? 'Underweight' : bmi < 25 ? 'Healthy weight' : bmi < 30 ? 'Overweight' : 'Obesity';
        document.getElementById('bmi-value').textContent = bmi.toFixed(1);
        document.getElementById('bmi-category').textContent = category;
        document.getElementById('bmi-gauge').style.setProperty('--bmi-position', (bmi < 18.5 ? 12.5 : bmi < 25 ? 37.5 : bmi < 30 ? 62.5 : 87.5) + '%');
        result.hidden = false;
    });
    form.addEventListener('reset', () => { result.hidden = true; });
})();
</script>
@endpush