<?php

return [
    'eyebrow' => 'Self-Guided Early Screening',
    'title' => 'Check Your Symptom Pattern',
    'subtitle' => 'Answer these brief questions based on what you observe in daily life—no blood work or ultrasound needed. Every variable comes directly from the trained research model.',
    'step_counter' => 'Step :current of :total',
    'pearl_progress_aria' => 'Screening step progress',
    'btn_next' => 'Continue',
    'btn_prev' => 'Back',
    'btn_submit' => 'View Screening Result',
    'btn_submitting' => 'Calculating estimate...',
    'keyboard_hint' => 'Tip: use number keys or arrow keys & Enter to navigate smoothly.',
    'exceeds_limit_warning' => 'Notice: the model metadata contains more than 12 form steps. The model has not been trimmed; please review metadata_pcos.json.',
    'unavailable_title' => 'Model Service Offline',
    'unavailable_desc' => 'The screening form connects to the FastAPI ML service to load the official feature schema. Please ensure the Python service is running on port 8001 and refresh.',

    'groups' => [
        'body' => 'Your Body',
        'cycle' => 'Menstrual Cycle',
        'physical' => 'Physical Signs',
        'lifestyle' => 'Daily Habits',
    ],

    'body' => [
        'weight_label' => 'Body weight (kg)',
        'weight_placeholder' => 'e.g. 58',
        'weight_unit' => 'kg',
        'height_label' => 'Height (cm)',
        'height_placeholder' => 'e.g. 158',
        'height_unit' => 'cm',
        'bmi_preview_label' => 'Auto-calculated Body Mass Index (BMI)',
        'bmi_waiting' => 'Enter weight (25–200 kg) & height (120–220 cm)',
        'bmi_categories' => [
            'underweight' => 'Underweight range',
            'normal' => 'Healthy normal range',
            'overweight' => 'Overweight range',
            'obese' => 'Obese range',
        ],
    ],

    'common_options' => [
        'Yes' => 'Yes',
        'No' => 'No',
        'May be' => 'Maybe',
        'Sometimes' => 'Sometimes',
    ],

    'fields' => [
        'BMI' => [
            'question' => 'What are your current weight and height?',
            'help' => 'Your BMI is calculated automatically from your weight (kg) and height (cm).',
        ],
        'Diagnosis_age' => [
            // TODO: Verify exact numeric age cutoffs for Youth / Young adult / Adult on the Kaggle dataset page (mdabdulkaium/pcos-dataset) before listing year ranges.
            'question' => 'Which age group do you currently belong to?',
            'help' => 'Select the life stage category that best describes you right now.',
        ],
        'Period_type' => [
            'question' => 'How regular is your menstrual cycle usually?',
            'help' => 'Irregular cycles include widely shifting intervals, skipped months, or periods arriving very infrequently.',
        ],
        'Gain_weight' => [
            'question' => 'Have you experienced unexplained weight gain or found it very hard to lose weight?',
            'help' => 'Choose "Maybe" if you notice a gradual upward trend despite steady eating habits.',
        ],
        'Overweight' => [
            'question' => 'Do you consider yourself currently overweight?',
            'help' => 'Based on your everyday awareness of your body weight.',
        ],
        'Excess_facial_hair' => [
            'question' => 'Do you notice coarse or dark hair growth on your face (such as upper lip or chin)?',
            'help' => 'Fine, soft peach fuzz is normal; look for thicker, darker strands.',
        ],
        'Excess_body_hair' => [
            'question' => 'Do you notice excess coarse hair growth on your body (chest, lower abdomen, or back)?',
            'help' => 'Thicker hair growth in areas typically less common for women.',
        ],
        'Dark_area' => [
            'question' => 'Have you noticed darkened, velvety skin in body folds (such as neck creases or underarms)?',
            'help' => 'Often looks like a deeper brownish shade along creases that does not wash off.',
        ],
        'Pimple_face' => [
            'question' => 'Do you frequently experience facial pimples or breakouts?',
            'help' => 'Recurring breakouts rather than an occasional single blemish.',
        ],
        'Hormonal_acne_face' => [
            'question' => 'Do breakouts flare up around your period or cluster along your chin and jawline?',
            'help' => 'Lower-face breakouts tied to monthly cycle shifts often reflect hormonal fluctuations.',
        ],
        'Losing_hair' => [
            'question' => 'Have you experienced noticeable scalp hair shedding or thinning?',
            'help' => 'Such as heavier shedding when washing/brushing or gradual widening of your hair part.',
        ],
        'Fast_food' => [
            'question' => 'Diet: do you eat fast food or ultra-processed meals regularly?',
            'help' => 'Including packaged fried snacks, takeout, or high-sugar/refined-flour meals several times a week.',
        ],
        'Blood_pressure' => [
            'question' => 'What is your usual blood pressure if you have had it checked?',
            'help' => 'If rarely checked and never told it is high or low, Normal is typically appropriate.',
        ],
        'Ex_pain_abdominal' => [
            'question' => 'Do you experience lower abdominal cramps or pain during periods?',
            'help' => 'Consider how often menstrual pain affects your daily comfort.',
        ],
        'Mood_swing_period' => [
            'question' => 'How strong are your mood swings right before or during your period?',
            'help' => 'From steady emotions to very intense pre-menstrual shifts.',
        ],
        'Mood_swing_normal' => [
            'question' => 'How strong are your mood changes on ordinary days outside your period?',
            'help' => 'Your general emotional steadiness during typical weeks.',
        ],
        'Craving_PT' => [
            'question' => 'How strong are your cravings for sweets or sugary snacks?',
            'help' => 'Intense sweet cravings can sometimes accompany insulin fluctuations.',
        ],
        'Depress' => [
            'question' => 'Do you frequently feel persistently low, down, or drained of motivation?',
            'help' => 'Recurring feelings of sadness or emotional heaviness.',
        ],
        'Mental_stress' => [
            'question' => 'Do you frequently experience high mental stress in daily life?',
            'help' => 'Ongoing pressure from studies, work, or daily responsibilities.',
        ],
        'Insomnia' => [
            'question' => 'Do you frequently have trouble falling asleep or sleeping soundly at night?',
            'help' => 'Including difficulty drifting off, waking repeatedly, or waking up unrefreshed.',
        ],
        'Slow_activity' => [
            'question' => 'Are you generally sedentary or less physically active in your routine?',
            'help' => 'Choose "Yes" if most days involve prolonged sitting without regular exercise, or "Maybe" if occasional.',
        ],
    ],

    'options' => [
        'Diagnosis_age' => [
            'Youth' => 'Youth',
            'Young adult' => 'Young adult',
            'Adult' => 'Adult',
        ],
        'Period_type' => [
            'Regular' => 'Regular',
            'Irregular' => 'Irregular',
        ],
        'Gain_weight' => [
            'No' => 'No',
            'May be' => 'Maybe',
            'Yes' => 'Yes',
        ],
        'Overweight' => [
            'No' => 'No',
            'Yes' => 'Yes',
        ],
        'Excess_facial_hair' => [
            'No' => 'No',
            'Yes' => 'Yes',
        ],
        'Excess_body_hair' => [
            'No' => 'No',
            'Yes' => 'Yes',
        ],
        'Dark_area' => [
            'No' => 'No',
            'Yes' => 'Yes',
        ],
        'Pimple_face' => [
            'No' => 'No',
            'Yes' => 'Yes',
        ],
        'Hormonal_acne_face' => [
            'No' => 'No',
            'Yes' => 'Yes',
        ],
        'Losing_hair' => [
            'No' => 'No',
            'Yes' => 'Yes',
        ],
        'Fast_food' => [
            'No' => 'No',
            'Yes' => 'Yes',
        ],
        'Blood_pressure' => [
            'Low' => 'Low',
            'Normal' => 'Normal',
            'High' => 'High',
        ],
        'Ex_pain_abdominal' => [
            'No' => 'No',
            'Sometimes' => 'Sometimes',
            'Yes' => 'Yes',
        ],
        'Mood_swing_period' => [
            'Normal' => 'Normal',
            'Medium' => 'Moderate',
            'High' => 'High',
            'Extreme' => 'Very high',
        ],
        'Mood_swing_normal' => [
            'Normal' => 'Normal',
            'Medium' => 'Moderate',
            'High' => 'High',
            'Extreme' => 'Very high',
        ],
        'Craving_PT' => [
            'Normal' => 'Normal',
            'Medium' => 'Moderate',
            'High' => 'High',
            'Extreme' => 'Very high',
        ],
        'Depress' => [
            'No' => 'No',
            'Yes' => 'Yes',
        ],
        'Mental_stress' => [
            'No' => 'No',
            'Yes' => 'Yes',
        ],
        'Insomnia' => [
            'No' => 'No',
            'Yes' => 'Yes',
        ],
        'Slow_activity' => [
            'No' => 'No',
            'May be' => 'Maybe',
            'Yes' => 'Yes',
        ],
    ],

    'option_hints' => [
        'Period_type' => [
            'Regular' => 'Arrives consistently each month with predictable spacing',
            'Irregular' => 'Cycle length varies widely, arrives late, or skips months',
        ],
        'Diagnosis_age' => [
            'Youth' => 'Adolescent / youth stage',
            'Young adult' => 'Young adult stage',
            'Adult' => 'Adult stage',
        ],
    ],

    'validation' => [
        'weight_required' => 'Please enter your body weight first.',
        'weight_numeric' => 'Weight must be a valid number.',
        'weight_range' => 'Weight must be between 25 and 200 kg.',
        'height_required' => 'Please enter your height first.',
        'height_numeric' => 'Height must be a valid number.',
        'height_range' => 'Height must be between 120 and 220 cm (1.20–2.20 m).',
        'field_required' => 'Please choose one option before continuing.',
        'field_invalid' => 'Selected value is not recognized by the model.',
    ],
];
