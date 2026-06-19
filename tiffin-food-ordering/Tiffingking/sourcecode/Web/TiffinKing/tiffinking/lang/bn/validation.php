<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Validation Language Lines
    |--------------------------------------------------------------------------
    |
    | The following language lines contain the default error messages used by
    | the validator class. Some of these rules have multiple versions such
    | as the size rules. Feel free to tweak each of these messages here.
    |
    */

    'accepted' => ':attribute টি অবশ্যই গ্রহণ করতে হবে।',
    'accepted_if' => ':other :value হলে :attribute টি অবশ্যই গ্রহণ করতে হবে।',
    'active_url' => ':attribute টি একটি বৈধ URL নয়।',
    'after' => ':attribute টি অবশ্যই :date এর পরের একটি তারিখ হতে হবে।',
    'after_or_equal' => ':attribute টি অবশ্যই :date এর সমান বা পরের তারিখ হতে হবে।',
    'alpha' => ':attribute এ শুধুমাত্র অক্ষর থাকতে পারে।',
    'alpha_dash' => ':attribute এ শুধুমাত্র অক্ষর, সংখ্যা, ড্যাশ এবং আন্ডারস্কোর থাকতে পারে।',
    'alpha_num' => ':attribute এ শুধুমাত্র অক্ষর এবং সংখ্যা থাকতে পারে।',
    'array' => ':attribute টি একটি অ্যারে হতে হবে।',
    'before' => ':attribute টি অবশ্যই :date এর আগের একটি তারিখ হতে হবে।',
    'before_or_equal' => ':attribute টি অবশ্যই :date এর সমান বা আগের তারিখ হতে হবে।',
    'between' => [
        'array' => ':attribute এর আইটেম সংখ্যা :min থেকে :max এর মধ্যে হতে হবে।',
        'file' => ':attribute এর আকার :min থেকে :max কিলোবাইটের মধ্যে হতে হবে।',
        'numeric' => ':attribute অবশ্যই :min থেকে :max এর মধ্যে হতে হবে।',
        'string' => ':attribute এর দৈর্ঘ্য অবশ্যই :min থেকে :max অক্ষরের মধ্যে হতে হবে।',
    ],
    'boolean' => ':attribute ক্ষেত্র অবশ্যই true অথবা false হতে হবে।',
    'confirmed' => ':attribute এর নিশ্চিতকরণ মেলেনি।',
    'current_password' => 'পাসওয়ার্ড সঠিক নয়।',
    'date' => ':attribute টি একটি বৈধ তারিখ নয়।',
    'date_equals' => ':attribute টি অবশ্যই :date এর সমান তারিখ হতে হবে।',
    'date_format' => ':attribute টি :format ফরম্যাটের সাথে মিলছে না।',
    'declined' => ':attribute টি প্রত্যাখ্যাত হতে হবে।',
    'declined_if' => ':other :value হলে :attribute টি প্রত্যাখ্যাত হতে হবে।',
    'different' => ':attribute এবং :other অবশ্যই ভিন্ন হতে হবে।',
    'digits' => ':attribute অবশ্যই :digits সংখ্যার হতে হবে।',
    'digits_between' => ':attribute অবশ্যই :min থেকে :max সংখ্যার মধ্যে হতে হবে।',
    'dimensions' => ':attribute এর ইমেজ ডাইমেনশন ভুল।',
    'distinct' => ':attribute ফিল্ডে ডুপ্লিকেট মান আছে।',
    'doesnt_end_with' => ':attribute নিম্নলিখিতগুলোর মধ্যে একটি দিয়ে শেষ হতে পারবে না: :values।',
    'doesnt_start_with' => ':attribute নিম্নলিখিতগুলোর মধ্যে একটি দিয়ে শুরু হতে পারবে না: :values।',
    'email' => ':attribute অবশ্যই একটি বৈধ ইমেইল ঠিকানা হতে হবে।',
    'ends_with' => ':attribute অবশ্যই নিম্নলিখিতগুলোর মধ্যে একটি দিয়ে শেষ হতে হবে: :values।',
    'enum' => 'নির্বাচিত :attribute অবৈধ।',
    'exists' => 'নির্বাচিত :attribute অবৈধ।',
    'file' => ':attribute অবশ্যই একটি ফাইল হতে হবে।',
    'filled' => ':attribute ফিল্ডে একটি মান থাকতে হবে।',
    'gt' => [
        'array' => ':attribute এ :value এর বেশি আইটেম থাকতে হবে।',
        'file' => ':attribute অবশ্যই :value কিলোবাইটের বেশি হতে হবে।',
        'numeric' => ':attribute অবশ্যই :value এর বেশি হতে হবে।',
        'string' => ':attribute অবশ্যই :value অক্ষরের বেশি হতে হবে।',
    ],
    'gte' => [
        'array' => ':attribute এ কমপক্ষে :value আইটেম থাকতে হবে।',
        'file' => ':attribute অবশ্যই :value কিলোবাইটের সমান বা বেশি হতে হবে।',
        'numeric' => ':attribute অবশ্যই :value এর সমান বা বেশি হতে হবে।',
        'string' => ':attribute অবশ্যই :value অক্ষরের সমান বা বেশি হতে হবে।',
    ],
    'image' => ':attribute অবশ্যই একটি ইমেজ হতে হবে।',
    'in' => 'নির্বাচিত :attribute অবৈধ।',
    'in_array' => ':attribute ক্ষেত্র :other এ নেই।',
    'integer' => ':attribute অবশ্যই একটি পূর্ণসংখ্যা হতে হবে।',
    'ip' => ':attribute অবশ্যই একটি বৈধ IP ঠিকানা হতে হবে।',
    'ipv4' => ':attribute অবশ্যই একটি বৈধ IPv4 ঠিকানা হতে হবে।',
    'ipv6' => ':attribute অবশ্যই একটি বৈধ IPv6 ঠিকানা হতে হবে।',
    'json' => ':attribute অবশ্যই একটি বৈধ JSON স্ট্রিং হতে হবে।',
    'lowercase' => ':attribute অবশ্যই ছোট হাতের অক্ষর হতে হবে।',
    'lt' => [
        'array' => ':attribute এর আইটেম সংখ্যা অবশ্যই :value এর কম হতে হবে।',
        'file' => ':attribute অবশ্যই :value কিলোবাইটের কম হতে হবে।',
        'numeric' => ':attribute অবশ্যই :value এর কম হতে হবে।',
        'string' => ':attribute অবশ্যই :value অক্ষরের কম হতে হবে।',
    ],
    'lte' => [
        'array' => ':attribute এর আইটেম সংখ্যা :value এর বেশি হতে পারবে না।',
        'file' => ':attribute অবশ্যই :value কিলোবাইটের সমান বা কম হতে হবে।',
        'numeric' => ':attribute অবশ্যই :value এর সমান বা কম হতে হবে।',
        'string' => ':attribute অবশ্যই :value অক্ষরের সমান বা কম হতে হবে।',
    ],
    'mac_address' => ':attribute অবশ্যই একটি বৈধ MAC ঠিকানা হতে হবে।',
    'max' => [
        'array' => ':attribute এর আইটেম সংখ্যা :max এর বেশি হতে পারবে না।',
        'file' => ':attribute এর আকার :max কিলোবাইটের বেশি হতে পারবে না।',
        'numeric' => ':attribute :max এর বেশি হতে পারবে না।',
        'string' => ':attribute এর দৈর্ঘ্য :max অক্ষরের বেশি হতে পারবে না।',
    ],
    'max_digits' => ':attribute এর সংখ্যা :max এর বেশি হতে পারবে না।',
    'mimes' => ':attribute অবশ্যই এই ধরনের ফাইল হতে হবে: :values।',
    'mimetypes' => ':attribute অবশ্যই এই ধরনের ফাইল হতে হবে: :values।',
    'min' => [
        'array' => ':attribute এ অন্তত :min আইটেম থাকতে হবে।',
        'file' => ':attribute এর আকার কমপক্ষে :min কিলোবাইট হতে হবে।',
        'numeric' => ':attribute এর মান কমপক্ষে :min হতে হবে।',
        'string' => ':attribute এর দৈর্ঘ্য কমপক্ষে :min অক্ষর হতে হবে।',
    ],
    'min_digits' => ':attribute এ অন্তত :min সংখ্যা থাকতে হবে।',
    'multiple_of' => ':attribute অবশ্যই :value এর গুণিতক হতে হবে।',
    'not_in' => 'নির্বাচিত :attribute অবৈধ।',
    'not_regex' => ':attribute ফরম্যাট অবৈধ।',
    'numeric' => ':attribute অবশ্যই একটি সংখ্যা হতে হবে।',
    'password' => [
        'letters' => ':attribute এ অন্তত একটি অক্ষর থাকতে হবে।',
        'mixed' => ':attribute এ অন্তত একটি বড় হাতের এবং একটি ছোট হাতের অক্ষর থাকতে হবে।',
        'numbers' => ':attribute এ অন্তত একটি সংখ্যা থাকতে হবে।',
        'symbols' => ':attribute এ অন্তত একটি প্রতীক থাকতে হবে।',
        'uncompromised' => 'দেওয়া :attribute তথ্য ফাঁস হয়েছে। অন্য একটি :attribute নির্বাচন করুন।',
    ],
    'present' => ':attribute ফিল্ড উপস্থিত থাকতে হবে।',
    'prohibited' => ':attribute ফিল্ড নিষিদ্ধ।',
    'prohibited_if' => ':other :value হলে :attribute ফিল্ড নিষিদ্ধ।',
    'prohibited_unless' => ':other :values এর মধ্যে না হলে :attribute ফিল্ড নিষিদ্ধ।',
    'prohibits' => ':attribute ফিল্ড :other এর উপস্থিতি বাধা দেয়।',
    'regex' => ':attribute ফরম্যাট অবৈধ।',
    'required' => ':attribute ফিল্ড আবশ্যক।',
    'required_array_keys' => ':attribute ফিল্ডে নিম্নলিখিত কী থাকা আবশ্যক: :values।',
    'required_if' => ':other :value হলে :attribute ফিল্ড আবশ্যক।',
    'required_if_accepted' => ':other গ্রহণ করলে :attribute ফিল্ড আবশ্যক।',
    'required_unless' => ':other :values এর মধ্যে না হলে :attribute ফিল্ড আবশ্যক।',
    'required_with' => ':values উপস্থিত থাকলে :attribute ফিল্ড আবশ্যক।',
    'required_with_all' => ':values উপস্থিত থাকলে :attribute ফিল্ড আবশ্যক।',
    'required_without' => ':values অনুপস্থিত থাকলে :attribute ফিল্ড আবশ্যক।',
    'required_without_all' => ':values গুলো একটিও উপস্থিত না থাকলে :attribute ফিল্ড আবশ্যক।',
    'same' => ':attribute এবং :other মিলতে হবে।',
    'size' => [
        'array' => ':attribute এ :size আইটেম থাকতে হবে।',
        'file' => ':attribute এর আকার :size কিলোবাইট হতে হবে।',
        'numeric' => ':attribute অবশ্যই :size হতে হবে।',
        'string' => ':attribute এর দৈর্ঘ্য :size অক্ষর হতে হবে।',
    ],
    'starts_with' => ':attribute অবশ্যই নিম্নলিখিতগুলোর মধ্যে একটি দিয়ে শুরু হতে হবে: :values।',
    'string' => ':attribute অবশ্যই একটি স্ট্রিং হতে হবে।',
    'timezone' => ':attribute অবশ্যই একটি বৈধ টাইমজোন হতে হবে।',
    'unique' => ':attribute ইতিমধ্যে গ্রহণ করা হয়েছে।',
    'uploaded' => ':attribute আপলোড ব্যর্থ হয়েছে।',
    'uppercase' => ':attribute অবশ্যই বড় হাতের অক্ষর হতে হবে।',
    'url' => ':attribute অবশ্যই একটি বৈধ URL হতে হবে।',
    'uuid' => ':attribute অবশ্যই একটি বৈধ UUID হতে হবে।',

    /*
    |--------------------------------------------------------------------------
    | Custom Validation Language Lines
    |--------------------------------------------------------------------------
    |
    | Here you may specify custom validation messages for attributes using the
    | convention "attribute.rule" to name the lines. This makes it quick to
    | specify a specific custom language line for a given attribute rule.
    |
    */

    'custom' => [
        'attribute-name' => [
            'rule-name' => 'custom-message',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Custom Validation Attributes
    |--------------------------------------------------------------------------
    |
    | The following language lines are used to swap our attribute placeholder
    | with something more reader friendly such as "E-Mail Address" instead
    | of "email". This simply helps us make our message more expressive.
    |
    */

    'attributes' => [],

];

