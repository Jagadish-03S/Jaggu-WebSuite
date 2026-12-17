// Supabase Configuration (Client-side with INSERT-only RLS)
// Replace YOUR_SUPABASE_PUBLISHABLE_KEY with your anon/publishable key from:
// Supabase Dashboard -> Project Settings -> API

window.SUPABASE_CONFIG = {
  url: 'https://acqnmspcigqzxvifufkq.supabase.co',
  publishableKey: 'sb_publishable_Q7PWg7kYWRtI-cYTS58fPA_UTqjgvSH'
};

async function supabaseInsertRegistration(payload) {
  const { url, publishableKey } = window.SUPABASE_CONFIG;

  if (!url || !publishableKey || publishableKey === 'YOUR_SUPABASE_PUBLISHABLE_KEY') {
    return {
      ok: false,
      error: 'Supabase publishable key is not configured. Add it in registration/config/supabase.js.'
    };
  }

  try {
    const response = await fetch(`${url}/rest/v1/student_registrations`, {
      method: 'POST',
      headers: {
        apikey: publishableKey,
        Authorization: `Bearer ${publishableKey}`,
        'Content-Type': 'application/json',
        Prefer: 'return=minimal'
      },
      body: JSON.stringify(payload)
    });

    if (response.status === 409) {
      return {
        ok: false,
        error: 'Duplicate registration number. Please try submitting again.'
      };
    }

    if (!response.ok) {
      const errData = await response.json().catch(() => ({}));
      return {
        ok: false,
        error: 'Supabase API error: ' + (errData.message || `HTTP ${response.status}`)
      };
    }

    const data = await response.json().catch(() => [payload]);
    return { ok: true, data: Array.isArray(data) ? data[0] : data };
  } catch (err) {
    return {
      ok: false,
      error: 'Network error while connecting to Supabase: ' + err.message
    };
  }
}
