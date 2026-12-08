<?php

return [
    'hero' => [
        'eyebrow' => 'Machine Learning Research & Reproductive Wellbeing',
        'title_before' => 'Reading Your',
        'title_accent' => 'Cycle',
        'title_after' => 'and Recognizing PCOS Earlier Through Data',
        'subtitle' => 'A gentle, non-invasive early PCOS screening approach powered by machine learning—using everyday body signals without requiring lab tests.',
        'intro' => 'Polycystic Ovary Syndrome (PCOS) is a hormonal and metabolic condition affecting roughly 1 in 10 women of reproductive age. Because its symptoms vary widely and are often brushed off as ordinary period troubles, many go undiagnosed for years.',
        'cta_primary' => 'Start Early Check',
        'cta_secondary' => 'Explore Methodology',
        'stats_aria' => 'Research model summary metrics',
        'stat_rows_label' => 'Cleaned Survey Records',
        'stat_rows_unit' => 'participants',
        'stat_rows_fallback' => 'Validated',
        'stat_model_label' => 'Final Unified Model',
        'stat_model_fallback' => 'Unified Ensemble',
        'stat_auc_label' => 'Test ROC-AUC / Accuracy',
        'stat_auc_sub' => 'Test accuracy :acc%',
        'stat_offline_note' => 'Connecting to model service...',
    ],

    'viewer3d' => [
        'placard_kicker' => 'Interactive 360° Visual Study',
        'placard_title' => 'Uterine Anatomy: Normal Ovary vs Polycystic Ovary (PCOS)',
        'placard_caption' => 'An educational 3D comparison showing the uterus, fallopian tubes, a smooth normal ovary on the left, and a polycystic ovary with raised peripheral follicles on the right.',
        'disclaimer' => 'Educational illustration, not medical imaging',
        'hint_drag' => 'Drag freely in all directions (360°) · Scroll or pinch to zoom',
        'reset_btn' => 'Reset view',
        'fullscreen_btn' => 'Fullscreen',
        'exit_fullscreen_btn' => 'Exit fullscreen',
        'fallback_alt' => 'Anatomical illustration of the uterus comparing a normal ovary and a polycystic ovary',
        'fallback_note' => 'Showing static illustration fallback (WebGL is unavailable on this device).',
        'hotspots' => [
            [
                'id' => 'follicles',
                'label' => 'Polycystic / PCOS Ovary (Right)',
                'detail' => 'Slightly enlarged ovary featuring numerous raised small follicles across its cortex where full egg maturation pauses due to hormonal signaling imbalance.',
            ],
            [
                'id' => 'stroma',
                'label' => 'Uterus & Fallopian Tubes',
                'detail' => 'Cross-section of the endometrial uterine cavity, cervix, and fallopian tubes. Infrequent ovulation in PCOS directly affects menstrual cycle regularity.',
            ],
            [
                'id' => 'hormone_signal',
                'label' => 'Comparison: Normal Ovary (Left)',
                'detail' => 'Normal-sized ovary with a smooth cortical surface, maturing and releasing a dominant egg regularly each cycle.',
            ],
        ],
    ],

    'learn' => [
        'eyebrow' => 'Listen to Body Signals',
        'title' => 'What Is PCOS & Which Signs Matter?',
        'lead' => 'PCOS goes beyond monthly calendars—it reflects a delicate conversation between reproductive hormones and metabolism. Every woman’s experience is unique, ranging from subtle shifts to pronounced daily symptoms.',

        'symptoms_title' => 'Common Signs & Symptoms',
        'symptoms_subtitle' => 'Seven everyday signals frequently observed during reproductive years:',
        'symptoms' => [
            [
                'code' => '01',
                'title' => 'Irregular or Infrequent Periods',
                'desc' => 'Cycles stretching past 35 days, fewer than 8–9 periods per year, or months without menstruation due to infrequent ovulation.',
            ],
            [
                'code' => '02',
                'title' => 'Excess Facial or Body Hair',
                'desc' => 'Coarser, darker hair growth on the upper lip, chin, chest, or lower abdomen (hirsutism) linked to elevated androgen activity.',
            ],
            [
                'code' => '03',
                'title' => 'Persistent Hormonal Acne',
                'desc' => 'Stubborn breakouts concentrated along the jawline, chin, or pre-menstrual window that resist standard skincare.',
            ],
            [
                'code' => '04',
                'title' => 'Unexplained Weight Gain or Resistance',
                'desc' => 'Gradual weight gain or difficulty losing weight despite steady habits, frequently connected to insulin sensitivity.',
            ],
            [
                'code' => '05',
                'title' => 'Darkened Skin in Body Folds',
                'desc' => 'Velvety, darker patches along skin creases such as the back of the neck, underarms, or groin (acanthosis nigricans).',
            ],
            [
                'code' => '06',
                'title' => 'Scalp Hair Thinning or Shedding',
                'desc' => 'Noticeably increased hair fall when brushing or gradual thinning near the crown influenced by hormonal balance.',
            ],
            [
                'code' => '07',
                'title' => 'Difficulty Conceiving',
                'desc' => 'Because egg release happens irregularly or unpredictably, planning pregnancy may benefit from supportive medical guidance.',
            ],
        ],

        'rotterdam' => [
            'badge' => 'Clinical Diagnostic Standard',
            'title' => 'Understanding the Rotterdam Criteria',
            'intro' => 'In clinical medicine, PCOS is NEVER diagnosed from a self-questionnaire alone. Physicians evaluate the Rotterdam Criteria—confirming at least 2 of the following 3 features after ruling out other endocrine conditions:',
            'pillars' => [
                [
                    'num' => 'I',
                    'title' => 'Ovulatory / Cycle Dysfunction',
                    'desc' => 'Infrequent menstruation (oligomenorrhea) or absence of regular ovulation (anovulation).',
                ],
                [
                    'num' => 'II',
                    'title' => 'Clinical or Lab Hyperandrogenism',
                    'desc' => 'Physical signs (excess hair growth, hormonal acne) and/or elevated androgen levels on blood tests.',
                ],
                [
                    'num' => 'III',
                    'title' => 'Polycystic Ovarian Morphology on Ultrasound',
                    'desc' => 'Ultrasound examination by a physician showing numerous small peripheral follicles or increased ovarian volume.',
                ],
            ],
            'note' => 'Only a licensed physician can evaluate these criteria comprehensively and provide an official diagnosis.',
        ],

        'actions_title' => 'Supportive Steps You Can Take',
        'actions_subtitle' => 'Practical, grounded ways to care for your hormonal health:',
        'actions' => [
            [
                'title' => 'Consult an OB-GYN or Endocrinologist',
                'desc' => 'Partner with a gynecologist or reproductive endocrinologist for personalized evaluation and reassurance.',
            ],
            [
                'title' => 'Complete Hormone & Ultrasound Checks When Advised',
                'desc' => 'Targeted blood panels, glucose/insulin checks, and pelvic ultrasound help your doctor understand the root picture.',
            ],
            [
                'title' => 'Nourish with Balanced, Low-Refined-Sugar Meals',
                'desc' => 'Prioritize fiber, vegetables, quality proteins, and slow-digesting carbs to steady blood sugar and insulin response.',
            ],
            [
                'title' => 'Move Regularly in Ways You Enjoy',
                'desc' => 'Brisk walks, cycling, swimming, or light strength sessions (~150 minutes weekly) naturally improve insulin sensitivity.',
            ],
            [
                'title' => 'Protect Restorative Sleep',
                'desc' => 'Aiming for 7–8 steady hours of sleep calms cortisol rhythms and supports metabolic recovery.',
            ],
            [
                'title' => 'Practice Gentle Stress Regulation',
                'desc' => 'Slow breathing, journaling, and mindful pauses matter—chronic stress directly influences reproductive hormone signaling.',
            ],
            [
                'title' => 'Avoid Unprescribed Medications or Supplements',
                'desc' => 'Never self-medicate with hormone regulators or high-dose supplements without a doctor’s supervision.',
            ],
            [
                'title' => 'Keep a Simple Menstrual Cycle Log',
                'desc' => 'Record start/end dates and recurring symptoms on paper or your phone to give your doctor clear clinical context.',
            ],
        ],
    ],

    'closing' => [
        'eyebrow' => 'A Note on Gentle Living',
        'quote' => '“Your body is not working against you—it is speaking through its quiet rhythms. Restful nights, nourishing meals, unhurried movement, and the courage to visit a doctor are lasting acts of kindness toward your future self.”',
        'pillars' => [
            [
                'title' => 'Rest & Restore',
                'text' => 'Give yourself consistent sleep windows so stress and metabolic hormones can recalibrate overnight.',
            ],
            [
                'title' => 'Nourish & Move',
                'text' => 'Ease back on sugary drinks, savor whole foods, and move steadily without punishing routines.',
            ],
            [
                'title' => 'Breathe & Check Early',
                'text' => 'Care for your peace of mind, and never hesitate to see a doctor when your cycle shifts.',
            ],
        ],
        'encouragement' => 'Whatever your screening indicates today, you are never walking this path alone. Listening to your body early is a brave, caring first step—one small habit at a time, your wellbeing is always worth tending to.',
    ],
];
