<?php

return [
    'eyebrow' => 'Early Screening Summary',
    'heading' => 'Your Symptom Pattern Overview',
    'probability_label' => 'Model Probability Estimate',
    'zone_prefix' => 'Indication Zone',
    'ask_ai_cta' => 'Ask AI about this result',
    'retake_cta' => 'Retake Screening',
    'privacy_badge' => 'Shown only on your screen—never stored anywhere.',
    'disclaimer_title' => 'Important Medical Notice',
    'disclaimer' => 'This output comes from a symptom-based early screening model and is NOT a medical diagnosis. Only a qualified physician can diagnose PCOS through clinical history, hormone testing, and ultrasound.',

    'zones' => [
        'low' => [
            'badge' => 'Low Risk',
            'title' => 'Low Risk Indication',
            'summary' => 'Based on the everyday signs you shared, your current profile falls within the model’s low-risk zone for PCOS patterns. While reassuring, continuing gentle care for your hormonal rhythm remains valuable.',
            'steps' => [
                'Keep nurturing consistent sleep, balanced whole-food nutrition low in refined sugars, and regular joyful movement.',
                'Continue tracking your monthly menstrual dates so any future shifts are easy to spot.',
                'If your cycle becomes irregular or new symptoms appear later on, feel comfortable checking in with a doctor.',
            ],
        ],
        'uncertain' => [
            'badge' => 'Further Checkup Recommended',
            'title' => 'Inconclusive Pattern — Clinical Checkup Advised',
            'summary' => 'Some of the signs you reported overlap with PCOS patterns, yet aren’t clear-cut enough to lean strictly one way. This middle zone is intentionally designed so borderline cases aren’t forced into a rigid "yes" or "no".',
            'steps' => [
                'Consider scheduling a relaxed visit with an OB-GYN or general practitioner for a fuller evaluation.',
                'Bring 3–6 months of menstrual cycle notes along with a list of symptoms you notice most often.',
                'Start supportive daily habits now, and avoid taking hormone-regulating supplements or medications without medical advice.',
            ],
        ],
        'high' => [
            'badge' => 'High Risk',
            'title' => 'High Risk Indication — Please Consult a Physician',
            'summary' => 'The symptom pattern you described closely aligns with PCOS profiles in the research dataset. Please remember this is not a verdict—PCOS is very manageable with timely, compassionate medical guidance.',
            'steps' => [
                'Schedule an appointment with an OB-GYN or endocrinologist for a proper clinical evaluation.',
                'A doctor can perform objective assessments (such as pelvic ultrasound and hormone panels under the Rotterdam criteria).',
                'Take heart: early awareness paired with tailored lifestyle and medical care makes a meaningful difference for long-term wellbeing.',
            ],
        ],
    ],
];
