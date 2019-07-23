{
  "@context": "https://schema.org",
  "@type": "Person",
  "address": {
    "@type": "PostalAddress",
    "addressLocality": "{{ SETTING.s('founder_address_locality', 'Tan Binh') }}",
    "addressRegion": "{{ SETTING.s('founder_address_region', 'Ho Chi Minh') }}",
    "addressCountry": "{{ SETTING.s('founder_address_country', 'Vietnam') }}",
    "postalCode": "{{ SETTING.s('founder_postal_code', '71315') }}"
  },
  "image": "{{ ROOT_URL }}{{ SETTING.s('founder_profile_photo', 'uploads/files/2019/06/04/founder-photo.jpg') }}",
  "name": "{{ SETTING.s('founder_name', 'David Truong') }}",
  "givenName": "{{ SETTING.s('founder_given_name', 'Hong') }}",
  "familyName": "{{ SETTING.s('founder_family_name', 'Truong') }}",
  "additionalName": "{{ SETTING.s('founder_additional_name', 'Thi Anh') }}",
  "jobTitle": "{{ SETTING.s('founder_job_title', 'CEO & Founder') }}",
  "email": "{{ SETTING.s('founder_email', 'anhhong0902@gmail.com') }}",
  "telephone": "{{ SETTING.s('founder_telephone', '+84-888-032-019') }}",
  "gender": "{{ SETTING.s('founder_gender', 'female') }}",
  "birthPlace": "{{ SETTING.s('founder_birth_place', 'Vung Tau') }}",
  "nationality": "{{ SETTING.s('founder_nationality', 'Vietnamese') }}",
  "alumniOf": "{{ SETTING.s('founder_alumiOf', 'UEH (DH Kinh Te Tp. HCM)') }}",
  "sameAs" : [
        {% for url in SETTING.s('founder_social_urls')|split('\n') %}{{ ('"' ~ url ~ '"')|raw }}{{ not loop.last?',' }}{% endfor %}
  ]
}
