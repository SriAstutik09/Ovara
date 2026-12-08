<?php

return [
    'button_label' => 'Ask AI',
    'title' => ':brand Educational Assistant',
    'subtitle' => 'Warm Q&A space on PCOS & supportive healthy habits',
    'online_badge' => 'Powered by Gemini AI',
    'welcome' => 'Hello! I am the :brand educational assistant. Feel free to ask about PCOS signs, how doctors evaluate PCOS, balanced nutrition, or what your screening zone means.',
    'context_attached' => 'Active result context: :zone (:pct%) — personal answers excluded',
    'clear_context' => 'Detach result context',
    'placeholder' => 'Ask a question about PCOS...',
    'send' => 'Send',
    'clear_history' => 'Clear chat',
    'clear_confirm' => 'Conversation cleared.',
    'typing' => 'Thoughtfully composing a reply...',
    'disclaimer' => 'For educational awareness only—not a medical diagnosis or prescription. For sudden severe pain or heavy bleeding, seek emergency care immediately.',
    'suggestions_label' => 'Quick prompts:',
    'suggestions' => [
        'What are the most common signs of PCOS?',
        'What kind of diet and exercise support PCOS best?',
        'How do doctors use the Rotterdam criteria?',
        'What does my screening zone mean?',
    ],
    'validation_empty' => 'Please enter a question first.',
    'validation_too_long' => 'Your message is too long (maximum :max characters).',
    'error_unconfigured' => 'The AI assistant is not configured on the server yet (GEMINI_API_KEY is empty in .env).',
    'error_throttled' => 'You have sent quite a few messages in the past minute. Please pause briefly and try again.',
    'error_unavailable' => 'Sorry, the AI assistant is currently busy or unreachable. Please try again in a moment.',
];
