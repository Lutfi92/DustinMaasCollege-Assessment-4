# Prompt Log – AI-Assisted Development

This document contains all prompts used during the assignment, including goals, outcomes, and reflections.

---

## Prompt 1 – Initial Feature Generation

**AI Tool:** Claude  
**Goal:** Generate a basic file upload feature with image processing using Laravel 12, following MVC and best practices.
**Prompt Used:** Generate a simple file upload feature with image processing.
Requirements:

- Laravel 12
- MVC architecture
- Use Form Request for validation
- Image upload (jpg, png only)
- Max file size 2MB
- Resize image to max width 1200px
- Store files using Laravel Storage
- Save file path, original name, and size in database according to user id
- Use a service class for image processing
- Simple Tailwind CSS upload form
  **Result:** The AI generated a functional upload system including controller, form request, service class, migration, model, and Blade view in addition to install the important packages like intervention/image for edit and process images.
  **Reflection:** The initial output was functional but lacked strict authorization policy.

## Prompt 2 – Laravel Best Practices Review

**AI Tool:** Claude  
**Goal:**  
enhance secutiry model and access control and protect files from unauthorized access.
**Prompt Used:** My application currently allows authenticated users to upload images and view them using public storage paths. I want to significantly enhance the security model and access control.
Design and Explain a secure solution that:

- Ensures that only the user who uploaded an image can access, view, or delete it
- Prevents direct public access to uploaded files (no public URLs)
- Stores uploaded files in a private, non-public directory
- Uses Laravel best practices (policies, authorization, storage disks, controllers)
- Protects against common vulnerabilities such as:
- IDOR (Insecure Direct Object References)
- Unauthorized file access
- MIME type spoofing
- Path traversal
  **Result:** AI provides high level of security by providing UUID-based routes, Laravel policies on every action
  , Private Storage, MIME Validation, Path validation checks.
