=== Cwebdesignp AI Website Assistant ===
Contributors: cpwebdesign
Tags: chatbot, ai, customer support, lead generation, ecommerce
Requires at least: 6.3
Requires PHP: 7.4
Tested up to: 7.2
Stable tag: 2.0.1
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Hosted AI assistant for website questions, product and service discovery, and customer enquiries.

== Description ==

Cwebdesignp AI Website Assistant connects WordPress websites to the CP ChatBot hosted service operated by CP Web Design. The assistant answers questions based on approved public pages and can recommend relevant products, services and pages.

The Free beta requires a public HTTPS WordPress site and verification of your email and domain. After approving the scanned pages, an administrator can test the assistant privately and then enable the public widget. The Free plan has usage limits.

CP Web Design also offers hosted Starter and Business plans. Existing commercial customers can connect their site with an assigned Website ID. For plan information, see https://chat.cwebdesignp.com/index.php?cp_offer=1. Payments and account management are handled by the hosted service. Availability depends on the service and billing country.

Features include:

* AI answers based on reviewed public website content.
* Website scanning and optional recurring updates.
* Product and service recommendations with verified links and available scanned metadata.
* Ten widget interface languages, suggested questions based on the approved site scan, and best-effort language detection.
* Automatic styling with optional local overrides.
* Optional customer enquiries, notifications and Sales Desk.
* Usage, recommendations and card-click statistics.

== External services ==

This plugin relies on the CP ChatBot hosted service (https://chat.cwebdesignp.com/) for account verification, website scanning, AI answers, quotas, enquiries and analytics. Merely installing or activating the plugin does not create an account or contact the service. Administrators initiate registration, recovery and setup explicitly. Existing customers can enable the service widget with their assigned website ID. When enabled for a commercial customer, the plugin loads the hosted widget script over HTTPS from chat.cwebdesignp.com. The Free widget script and styles are included in the plugin.

Registration sends the business email, website origin, installation verification material and verification codes to the service. The service checks public domain proof. Authorized scanning reads public pages, URLs and available product or service information. A private AI test sends the test question, recent context and relevant approved content. When the public widget is enabled, visitor chat messages, recent context, service identifiers and usage information are processed by the hosted service. Recommendation card clicks can be recorded. If the enquiry feature is explicitly enabled, visitor-provided contact details and enquiry messages are sent to the service and made available to the verified business through its private Sales Desk. Enquiry notification emails contain a link to the private portal rather than the visitor contact details. The enquiry form fields are handled separately from AI requests. The hosting and mail services may also process connection or delivery information.

CP ChatBot uses OpenAI to generate AI responses from questions, recent context and relevant website content. The plugin does not send a request to OpenAI directly. See https://openai.com/policies/privacy-policy/ and https://developers.openai.com/api/docs/guides/your-data for information about API data handling. AI service availability is subject to the provider’s supported locations: https://help.openai.com/en/articles/7947663-chatgpt-and-openai-api-supported-countries-and-territories.

CP ChatBot service data notice: https://chat.cwebdesignp.com/index.php?cp_service_notice=1

Service support and data requests: contact@cwebdesignp.com

Beta privacy information: https://chat.cwebdesignp.com/index.php?cp_privacy=1

Beta service terms: https://chat.cwebdesignp.com/index.php?cp_terms=1

== Source code ==

The complete local plugin source is included in this package under the GPLv2 or later license (see LICENSE.txt). The editable PHP source is in cwebdesignp-ai-website-assistant.php. The editable Free widget JavaScript is in free-widget.js, with its styles in free-widget.css. Administrative styles are in admin.css. These files are loaded directly; no compilation, bundling, minification, or build tools are required to run or modify the plugin. The separately hosted CP ChatBot service provides AI processing and account services as described above.

== Installation ==

1. Install and activate the plugin on a public HTTPS WordPress website.
2. Open Settings > Cwebdesignp AI Website Assistant.
3. Confirm your email and domain; authorize scanning of public pages.
4. Review the scanned content and run a private AI test.
5. Review your visitor privacy notice and explicitly enable the public widget.
6. Optionally enable recurring scans and customer enquiries.

Existing commercial customers can enter their assigned public website ID and enable the widget. Existing local settings remain in place on update. Do not share private installation credentials.

== Frequently Asked Questions ==

= Is an API key required? =

No personal OpenAI API key is required. AI processing is provided by the hosted CP ChatBot service.

= Is the Free service unlimited? =

No. The current beta has a per-site allowance of 20 sessions and 100 AI requests per UTC month, with daily, session and global safeguards. Scan limits and availability are controlled by the service. Private tests count toward usage.

= Does the assistant guarantee accurate prices or bookings? =

No. Recommendations depend on approved website information. Prices and availability may change; visitors should confirm with the business. The plugin does not complete purchases or confirm bookings.

= How do I stop the service? =

Disable the widget, automatic website updates and enquiry collection in settings. Deactivating the plugin removes its widget from WordPress but does not automatically delete the hosted account or revoke previously authorized server-side scanning. Contact support for account deletion and hosted data requests.

= What happens to my data on updates? =

Local settings are preserved. Existing remote account data is not deleted when the plugin is updated. Back up your site before updates.

= Can I export or erase my data? =

WordPress Tools > Export Personal Data includes local registration email and website origin. Private keys and hosted data are not included. The WordPress erasure tool reports retained registration data rather than silently disconnecting the account. Administrators may clear local settings after disabling the service. For hosted data requests contact support; disabling or clearing local settings does not delete the hosted account.

== Changelog ==

= 2.0.1 =
* Update the WordPress plugin name and text domain for directory review.
* Include readable Free widget source and document source locations.
* Preserve hosted service endpoints and existing local account settings.

= 2.0.0 =
* Read administrative form fields through the existing capability and nonce guard before validating each field.

= 2.0.0-rc.27 =
* Place WordPress admin notices below the settings header.
* Clarify Free setup, hosted service requests and commercial account management.

= 2.0.0-rc.26 =
* Show localized suggested questions in the Free widget using the saved website scan.

= 2.0.0-rc.25 =
* Select regional privacy information from the site settings, with an administrator override.

= 2.0.0-rc.24 =
* Update the Free enquiries retention notice for the hosted seven-day retention policy.

= 2.0.0-rc.23 =
* Collapse the Free widget privacy details into a short, localized disclosure.

= 2.0.0-rc.22 =
* Validate display filters against allowed values and read domain probes from the REST request.

= 2.0.0-rc.21 =
* Normalize scalar form input before checking consent, action names, codes and record IDs.

= 2.0.0-rc.20 =
* Document the tested WordPress series and version the commercial widget loader.

= 2.0.0-rc.19 =
* Match the commercial widget accent to the website by default when no appearance choice is saved.
* Show the active plugin version in Settings.

= 2.0.0-rc.18 =
* Clarify which subscription actions open a comparison or a preview.
* Separate service requirements for Free setup and existing commercial connections.

= 2.0.0-rc.17 =
* Commercial portal supports verified email access to multiple independent website profiles; WordPress connection settings remain site-specific.

= 2.0.0-rc.16 =
* Link to registered-email commercial account recovery (central engine RC7); Free recovery remains separate.

= 2.0.0-rc.15 =
* Distinguish existing commercial connections from Free account recovery; retain all existing local settings.
* Correct displayed release candidate version and accept release candidate server versions.
* Commercial account login and recovery remain separate.

= 2.0.0-rc.14 =
* Shows server-confirmed prepaid subscription totals and discounts. No live billing.

= 2.0.0-rc.12 =
* Clarify the hosted customer portal link. Compatible with V11.0.0 RC2 subscription rehearsal.
* No real checkout or recurring payment is enabled.

= 2.0.0-rc.10 =
* Reject malformed Free chat JSON and update enquiry notification privacy wording.
* Compatible with hosted service V10.9.9.

= 2.0.0-rc.8 =
* Adds rolling engagement reports after the server update. No billing or entitlement changes.


= 2.0.0-rc.7 =
* Harmonized the widget and customer settings visual style; no changes to service limits or authentication.


= 2.0.0-rc.7 =
* Clarified access to the hosted client portal for usage and enquiries.
* Commercial collection and notifications remain subject to company-specific authorization.


= 2.0.0-rc.7 =
* Show separate Free usage warnings at 80%, 90% and 100% of monthly allowances. No new network calls or changes to service limits.

= 2.0.0-rc.4 =
* Shows published plan prices from authenticated status refresh (requires server 10.9.4); falls back to the hosted offer when not confirmed recently.
* Simplified automatic update information and estimated next update. No new outbound calls.
* Server adds bounded contact extraction and reviewed batch approval for commercial scanner.
* Public checkout and automatic paid activation remain disabled.

= 2.0.0-rc.3 =
* Improved automatic name fallback and shared widget styling; compatible with server 10.9.3.


= 2.0.0-rc.2 =
* Improved Free widget layout, conversation readability and verified recommendation presentation. Requires central V10.9.2 for relative reference recovery.
* Public checkout remains disabled.

= 2.0.0-rc.1 =
* Cumulative release candidate for controlled testing. Corrected the dashboard version label.
* Public checkout remains unavailable. This build is not yet approved for directory submission.

= 2.0.0-beta.25 =
* Link to the current hosted subscription offer instead of embedding mutable prices.


= 2.0.0-beta.24 =
* Updated the self-service plan comparison to EUR 0 / 67 / 161 per month with no mandatory setup fee.
* No payment or automatic subscription activation is enabled.

= 2.0.0-beta.23 =
* Added links to beta privacy information and service terms.
* Added local data export, retained-data notice and explicit local settings cleanup.
* Hosted data deletion remains a verified support process.


= 2.0.0-beta.22 =
* Added service disclosure, license text and privacy policy guidance.
* Enqueued local admin stylesheet and protected explicit private data reads with nonces.
* Removed the payment simulation interface from the distribution candidate.

= 2.0.0-beta.21 =
* Added recovery of existing Free accounts using verified email and domain proof.
