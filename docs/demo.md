# Prototype demonstration

[Documentation index](README.md) · [Local setup](../README.md#setup-from-a-fresh-clone)

Run the website on your computer and open [CropShield login](http://127.0.0.1:8001/login). Have a demo account ready for each role. The labeled corn and eggplant samples run without a Gemini key.

## Practice accounts

Use the [local demo accounts](../README.md#local-demo-accounts) to switch between worker, owner, and administrator. These accounts work on the local demo site. Seeding refreshes their passwords and inserts missing practice records.

## Ten-minute walkthrough

1. Introduce the farm, the crop screening/monitoring problem, and the three roles.
2. Log in as each seeded role, show its landing page, and log out between accounts.
3. While logged out, type `/owner`; show the login redirect. As a worker, type `/admin`; show the 403 page.
4. As a demo worker, open **Try a sample → Load corn example → Show demo result**. To demonstrate eggplant, choose **Load eggplant example** instead. Explain that the result is preliminary and simulated.
5. Save the case, open **Add follow-up**, enter later symptoms/actions/change, and select the labeled later crop illustration. Save, compare the photos, and open **Print summary**.
6. Log in as owner to review the case and schedule a follow-up. Log in as admin to show **User access → Create user** and the referenced condition library.
7. Demonstrate validation with missing symptoms or a closing status without a reason. Show the field errors and retained details.
8. Start another sample and select **Temporary service error**. Submit, then use **Retry check**. Select **Unclear submission** to show the retake action. Use **No supported reference** to save a corn or eggplant observation for monitoring when no reference matches.
9. Open the [code walkthrough](technical-guide.md). Each group member should be able to explain the relevant controller, middleware, model relationship, and Blade form.

## Backup images

The [screenshot archive](screenshots/README.md) shows the earlier Laravel prototype. For the current scope, demonstrate the site or capture fresh screenshots from the corn or eggplant workflow.
