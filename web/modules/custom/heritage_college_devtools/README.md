# Heritage College DevTools

Developer toolkit and AI assistant module for the **Heritage College CMS** Drupal portfolio project.

This module adds an admin DevTools area with:

- DevTools dashboard
- AI Assistant page
- Anthropic / Claude settings page
- Module Generator preview tool
- Route Explorer
- Project Inspector
- Custom permissions
- Service-based architecture

---

## 1. Requirements

This module expects:

- Drupal 10 or Drupal 11
- DDEV running successfully
- A working Drupal project root, for example:

```bash
~/Development/harryDrupal
```

Your project should have this structure:

```text
harryDrupal/
├── composer.json
├── vendor/
├── web/
│   ├── core/
│   ├── modules/
│   └── themes/
└── .ddev/
```

---

## 2. Download and unzip the module

Download the ZIP file, then unzip it into your Drupal custom modules folder.

From your Drupal project root:

```bash
cd ~/Development/harryDrupal
mkdir -p web/modules/custom
unzip ~/Downloads/heritage_college_devtools.zip -d web/modules/custom
```

After unzipping, you should have:

```text
web/modules/custom/heritage_college_devtools/
├── heritage_college_devtools.info.yml
├── heritage_college_devtools.routing.yml
├── heritage_college_devtools.services.yml
├── heritage_college_devtools.permissions.yml
├── src/
├── config/
├── css/
├── js/
└── README.md
```

If you already have an older test version of the module, back it up first:

```bash
mv web/modules/custom/heritage_college_devtools web/modules/custom/heritage_college_devtools_old
unzip ~/Downloads/heritage_college_devtools.zip -d web/modules/custom
```

---

## 3. Enable the module

Run:

```bash
ddev drush en heritage_college_devtools -y
ddev drush cr
```

If Drupal says the module is already enabled, run:

```bash
ddev drush cr
```

---

## 4. Visit the DevTools dashboard

Go to:

```text
/admin/heritage-college/devtools
```

Or use the admin menu:

```text
Administration → Configuration → Development → Heritage College DevTools
```

You should see tabs for:

```text
Dashboard
AI Assistant
Module Generator
Routes
Project Inspector
Settings
```

---

## 5. Set permissions

The module defines two permissions:

```text
Access Heritage College DevTools
Administer Heritage College DevTools
```

As user 1, you should already be able to access everything.

For other administrator roles, go to:

```text
/admin/people/permissions
```

Then enable:

```text
Access Heritage College DevTools
Administer Heritage College DevTools
```

---

## 6. Configure Claude / Anthropic API key

Go to:

```text
/admin/heritage-college/devtools/settings
```

Add your Anthropic API key.

For local demo use, the key is stored in Drupal configuration. Do **not** commit real API keys to Git.

After saving, clear cache:

```bash
ddev drush cr
```

---

## 7. Test the AI Assistant

Go to:

```text
/admin/heritage-college/devtools/ai-assistant
```

Try a prompt like:

```text
Suggest fields for a Drupal Event content type for a college website.
```

If you have not configured an API key yet, you should see:

```text
Anthropic API key is not configured.
```

That means the module is installed correctly, but the API key is missing.

---

## 8. Test the Module Generator

Go to:

```text
/admin/heritage-college/devtools/module-generator
```

Example values:

```text
Module machine name: heritage_college_scholarships
Module name: Heritage College Scholarships
Description: Provides scholarship content and administration tools.
Package: Heritage College
```

Click **Generate Module Preview**.

This currently generates a preview of module files. It does not write files to disk yet.

---

## 9. Test the Route Explorer

Go to:

```text
/admin/heritage-college/devtools/routes
```

This page lists available Drupal routes and helps inspect route names, paths, and defaults.

---

## 10. Test the Project Inspector

Go to:

```text
/admin/heritage-college/devtools/project-inspector
```

This page summarizes project-level Drupal information such as installed modules, themes, and entity/bundle data.

---

## 11. Export configuration

After enabling and configuring the module, export config:

```bash
ddev drush cex -y
```

Then commit your project changes:

```bash
git add web/modules/custom/heritage_college_devtools config composer.json composer.lock
git commit -m "feat(devtools): add Heritage College developer toolkit"
```

If you only added the custom module and no Composer packages changed, `composer.json` and `composer.lock` may not have changes.

---

## 12. Recommended .gitignore

Make sure your Drupal project `.gitignore` includes Drupal-generated files:

```gitignore
/vendor/
/web/core/
/web/modules/contrib/
/web/themes/contrib/
/web/profiles/contrib/
/web/sites/*/files/
/web/sites/*/private/
/web/sites/*/settings.php
/web/sites/*/services.yml
.env
.DS_Store
```

Do commit:

```text
web/modules/custom/heritage_college_devtools
config/sync
composer.json
composer.lock
README.md
docs/
```

Do not commit:

```text
vendor/
web/core/
web/sites/default/files/
real API keys
```

---

## 13. Common troubleshooting

### Drupal says the module does not exist

Check that the module folder is in the right place:

```bash
ls web/modules/custom/heritage_college_devtools
```

If the folder is nested twice, fix it. This is wrong:

```text
web/modules/custom/heritage_college_devtools/heritage_college_devtools/
```

The correct path is:

```text
web/modules/custom/heritage_college_devtools/
```

### YAML duplicate key error

Run:

```bash
ddev drush cr
```

If the error remains, check these files for duplicate route or tab keys:

```text
heritage_college_devtools.routing.yml
heritage_college_devtools.links.task.yml
heritage_college_devtools.services.yml
```

### Service not found error

Clear cache:

```bash
ddev drush cr
```

Then verify services are defined in:

```text
web/modules/custom/heritage_college_devtools/heritage_college_devtools.services.yml
```

### API key message appears

This is expected until you add an Anthropic API key at:

```text
/admin/heritage-college/devtools/settings
```

### DDEV commands hang

Check Docker first:

```bash
docker info
```

If Docker hangs, restart Docker Desktop before troubleshooting Drupal.

---

## 14. Next planned features

Future improvements:

- Write generated modules to disk
- Add OpenAI and Ollama providers
- Add prompt history
- Add YAML generator
- Add Views generator
- Add Service Explorer
- Add Config Explorer
- Add code review helper
- Add error analyzer
- Add automated tests

---

## 15. Quick command summary

```bash
cd ~/Development/harryDrupal
mkdir -p web/modules/custom
unzip ~/Downloads/heritage_college_devtools.zip -d web/modules/custom
ddev drush en heritage_college_devtools -y
ddev drush cr
```

Visit:

```text
/admin/heritage-college/devtools
```
