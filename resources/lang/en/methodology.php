<?php

return [
    'meta_title' => 'Research Methodology — :name',
    'eyebrow' => 'Scientific Transparency & Model Pipeline',
    'title' => 'The Machine Learning Methodology Behind :name',
    'lead' => 'This page documents how the dataset was cleaned, how 7 candidate algorithms were benchmarked using repeated stratified cross-validation, and how a single unified ensemble with calibrated risk zones powers lab-free early screening.',
    'back_home' => 'Back to Home',
    'download_cta' => 'Download Research Notebook (.ipynb)',
    'download_sub' => 'Full experiments, before–after comparisons, calibration curves, and export code are preserved in the Google Colab notebook.',

    'pipeline_title' => 'Six-Stage Research Pipeline',
    'pipeline_subtitle' => 'Engineered to prevent data leakage and eliminate conflicting dual-model outputs.',
    'stages' => [
        [
            'step' => '01',
            'title' => 'Dataset & Non-Lab Scope',
            'desc' => 'Built on a PCOS symptom survey dataset (Kaggle: mdabdulkaium/pcos-dataset). Laboratory hormone and ultrasound columns were isolated strictly as an upper-bound reference in the notebook and excluded from the web screening model.',
        ],
        [
            'step' => '02',
            'title' => 'Before–After Data Cleaning',
            'desc' => 'Removed duplicate rows before and after text standardization, imputed noisy categorical entries via mode, corrected anomalous height values (< 1.0 m) using median height, and recomputed clean BMI values.',
        ],
        [
            'step' => '03',
            'title' => 'Stratified Split & Objective Feature Selection',
            'desc' => 'Stratified train–test splitting (80:20 primary split, 70:30 stability check) was performed BEFORE feature selection. Candidate non-lab feature sets (capped at 12 features) were scored on training folds only via Mutual Information and Repeated Stratified CV.',
        ],
        [
            'step' => '04',
            'title' => 'Benchmarking 7 Algorithms + Hyperparameter Tuning',
            'desc' => 'Seven classifiers—Logistic Regression, SVM (RBF), Random Forest, Extra Trees, XGBoost, LightGBM, and CatBoost—were tuned via 5-fold RandomizedSearchCV on training data and evaluated using 5×3 Repeated Stratified CV.',
        ],
        [
            'step' => '05',
            'title' => 'Single Unified Ensemble & Calibrated Risk Zones',
            'desc' => 'To resolve conflicting predictions from running two separate models, the top 3 tuned estimators were combined via Soft Voting and Stacking. Low/Uncertain/High zone cutoffs were calibrated from out-of-fold training probabilities.',
        ],
        [
            'step' => '06',
            'title' => 'Holdout Test Evaluation & Feature Importance',
            'desc' => 'The 20% test set was evaluated once at the end for ROC-AUC, Accuracy, Precision, Recall, F1, Brier calibration, and model-agnostic Permutation Importance.',
        ],
    ],

    'metrics_title' => 'Live Model Performance Metrics',
    'metrics_subtitle' => 'Every figure below is fetched dynamically from the live ML service /schema endpoint.',
    'metrics_unavailable' => 'Live metrics are temporarily hidden while the ML service is offline.',
    'model_card' => [
        'model_name' => 'Selected Final Model',
        'feature_set' => 'Selected Feature Set',
        'trained_date' => 'Training Date',
        'dataset_size' => 'Cleaned Dataset Size',
        'dataset_unit' => 'participant rows',
        'thresholds' => 'Risk Zone Cutoffs (OOF)',
        'low_zone' => 'Low ≤ :val',
        'uncertain_zone' => 'Checkup :low – :high',
        'high_zone' => 'High ≥ :val',
    ],
    'test_metrics_heading' => 'Holdout Test Set (80:20 Split)',
    'cv_metrics_heading' => 'Repeated Stratified CV (5×3)',
    'metric_labels' => [
        'Akurasi (%)' => 'Accuracy',
        'Precision (%)' => 'Precision',
        'Recall (%)' => 'Sensitivity (Recall)',
        'F1 (%)' => 'F1 Score',
        'ROC-AUC (%)' => 'ROC-AUC',
        'ROC-AUC' => 'Mean ROC-AUC',
        'AUC std' => 'AUC Std Dev (±)',
        'Akurasi' => 'CV Accuracy',
        'Recall' => 'CV Recall',
        'F1' => 'CV F1 Score',
    ],

    'features_title' => 'Active Model Features (:count Variables)',
    'features_subtitle' => 'Listed in the exact column order expected during inference—every single feature can be answered without laboratory tests.',
    'feature_col_order' => 'Order',
    'feature_col_code' => 'Variable Key',
    'feature_col_question' => 'User-Facing Question',
    'feature_col_type' => 'Type & Raw Values',
    'feature_type_numeric' => 'Numeric (auto-computed from weight & height)',

    'algorithms_title' => 'Seven Benchmarked Algorithms',
    'algorithms' => [
        ['name' => 'Logistic Regression', 'role' => 'Regularized linear baseline; strong resistance to overfitting on compact binary/ordinal tabular data.'],
        ['name' => 'SVM (RBF)', 'role' => 'Captures smooth non-linear decision boundaries across standardized feature space.'],
        ['name' => 'Random Forest', 'role' => 'Bagged decision-tree ensemble offering strong resilience to survey noise.'],
        ['name' => 'Extra Trees', 'role' => 'Randomized split thresholds that further reduce estimator variance.'],
        ['name' => 'XGBoost', 'role' => 'Regularized gradient-boosted trees tailored for tabular interactions.'],
        ['name' => 'LightGBM', 'role' => 'Efficient leaf-wise gradient boosting with fine-grained complexity regularization.'],
        ['name' => 'CatBoost', 'role' => 'Ordered boosting architecture engineered to curb overfitting on smaller datasets.'],
    ],

    'limitations_title' => 'Study Limitations & Scientific Caution',
    'limitations' => [
        [
            'title' => 'Modest Sample Size',
            'desc' => 'With roughly 675–680 cleaned rows, small 1–2% metric differences fall within sampling variance; repeated CV and holdout test scores should be interpreted together.',
        ],
        [
            'title' => 'Single External Survey Source',
            'desc' => 'Records originate from a single public dataset, meaning demographic patterns, dietary habits, and self-reporting may differ from Indonesian populations.',
        ],
        [
            'title' => 'Need for Local Clinical Validation',
            'desc' => 'Any clinical deployment requires prospective validation with local patient cohorts verified by physicians using Rotterdam Criteria.',
        ],
        [
            'title' => 'Non-Lab Screening Scope',
            'desc' => 'Omitting blood hormone panels and ultrasound makes early awareness widely accessible, but means outputs serve strictly as a prompt to seek medical care—never a diagnosis.',
        ],
    ],

    'privacy_title' => 'Privacy & Security Commitment',
    'privacy_points' => [
        'Zero Health Data Storage: Questionnaire answers and predicted probabilities are processed transiently in memory and NEVER saved to any database or server log file.',
        'Minimal AI Context Sharing: Clicking "Ask AI about this result" passes only the risk zone label and percentage estimate—none of your individual symptom answers.',
        'Server-Side Credential Protection: Both FastAPI ML calls and Gemini API requests happen strictly on the Laravel backend, protected by CSRF tokens and per-IP rate limiting.',
    ],

    'libs_title' => 'Training Environment Library Versions',
];
