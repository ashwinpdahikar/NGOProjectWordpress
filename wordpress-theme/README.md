# National CRS WordPress Theme

This is a WordPress theme converted from the static HTML site of National Child Relief Services.

## Installation

1. Upload the `wordpress-theme` folder to `wp-content/themes/` in your WordPress installation.
2. Rename the folder to `national-crs`.
3. Activate the theme in WordPress admin.

## Features

- Custom post types for News, Patients, and Projects.
- Revolution Slider for homepage.
- Responsive design.
- Social media integration.

## Setup

1. Install and activate the Revolution Slider plugin if needed.
2. Create pages for About Us, Contact, Donate, Gallery, Projects, Video, Events, Legal, Press Release, Join Now, etc.
3. Assign the corresponding page templates (e.g., page-about.php for About Us page).
4. Set up the primary menu in Appearance > Menus.
5. Add content to custom post types.
6. For detail pages (patient_details, project_details, news, details), create pages or use custom post types.

## Page Templates Created

- page-about.php
- page-contact.php
- page-donate.php
- page-events.php
- page-gallery.php
- page-join_now.php
- page-legal.php
- page-projects.php

For remaining pages like press_release.html, video.html, etc., create similar templates by reading the HTML files and extracting content.

## Notes

- The slider is hardcoded in index.php. You may need to adjust it.
- Upload patient images and documents to the media library.
- Configure permalinks for clean URLs.