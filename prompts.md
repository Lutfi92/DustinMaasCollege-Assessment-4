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

## Prompt 2 – Laravel Security Review

**AI Tool:** Claude  
**Goal:**  
enhance secutiry model and access control and protect files from unauthorized access.
**Prompt Used:** My application currently allows authenticated users to upload images and view them using public storage paths. I want to significantly enhance the security model and access control.
Design and Explain a secure solution that:

- Ensures that only the user who uploaded an image can access, view, or delete it
- Prevents direct public access to uploaded files (no public URLs)
- Stores uploaded files in a private, non-public directory
- Uses Laravel best practices (policies, authorization, storage disks, controllers)
- Protects against common vulnerabilities
  **Result:** AI provides high level of security by providing UUID-based routes, Laravel policies on every action,  
   , Private Storage, MIME Validation, Path validation checks.
  **Reflection:** Security-related prompts were especially effective when they were specific. File uploads are a common risk area where AI output must be treated cautiously.

## Prompt 3 – Laravel Best Practices Review

**AI Tool:** Claude  
 **Goal:** Check whether the generated Laravel code follows common best practices and highlight areas for improvement.
**Prompt Used:** review the generated Laravel code and check if it follows common Laravel best practices.
Focus on:

- Code structure and readability
- Database queries (possible N+1 issues or unnecessary queries)
- Simple performance or caching considerations
  Explain why an improvement would be beneficial

List any potential issues or improvements you notice and briefly explain why they matter

**Result:** DI used AI to enhance the previously generated Laravel code, mainly focusing on performance, data integrity, and code quality.
High-priority improvements focused on performance and reliability, such as adding caching for file responses, wrapping file uploads in database transactions.
Medium-priority improvements improved maintainability by reducing code duplication, moving hardcoded values to configuration files, and simplifying storage checks.
Low-priority improvements focused on readability and structure, including cleaner authorization handling, improved error handling, and small model-level enhancements.
After refactoring, the upload listing page became significantly faster and the overall codebase more structured and maintainable, while all existing security measures remained intact.
**Reflection:** This phase demonstrated how much impact well-structured prompts can have on the quality of AI-generated code. By refining the prompt and clearly defining the goals, the AI was able to improve performance, structure, and maintainability without manual code changes.
The process showed that AI can effectively handle optimization and refactoring tasks when given sufficient context and clear instructions. At the same time, reviewing the generated output remains important to understand the changes made and to ensure they align with Laravel best practices.
Overall, this phase reinforced that prompt quality directly influences AI output, and that AI can be a powerful tool for improving existing code when used in a controlled and well-defined way.

## Prompt 4 – Enhance UI

**AI Tool:** Claude  
 **Goal:** Improve navigation consistency and user experience by integrating the uploads page into the main layout and enhancing the image upload interface.
**Prompt Used:**

- Add a new Uploads link to the navigation section in resources/views/layouts/app.blade.php, The link should point to the route named "uploads.index".
- Update resources/views/uploads/index.blade.php to extend and use the same layouts.app layout.
- Improve the image upload user interface by adding a simple upload progress bar using JavaScript.

**Result:** The AI updated the main layout to include a navigation link to the uploads page and refactored the uploads view to use the shared layout for consistent styling.
The image upload form was enhanced with a progress bar, providing better feedback to users during file uploads.
These changes improved usability while keeping the implementation simple and aligned with Laravel best practices.
**Reflection:** This step showed how clear and well-scoped prompts help the AI produce useful and maintainable UI improvements.
By focusing on reuse of existing layouts and simple enhancements, the AI-generated changes improved consistency and user experience without adding unnecessary complexity.
It also demonstrated the importance of keeping UI logic clean and aligned with the existing project structure.

## Prompt 5 – Create tests

**AI Tool:** Claude  
 **Goal:** Improve navigation consistency and user experience by integrating the uploads page into the main layout and enhancing the image upload interface.
**Prompt Used:**
Create automated tests for the image upload functionality covers:

- Successful image upload
- Validation failures
- Authorization failures
- Proper database record creation on success
- Correct error responses on failure
  Briefly explain what each test verifies

**Result:** The AI generated tests that verify successful uploads, handle common failure cases, and confirm correct database behavior.
These tests help ensure the upload feature is reliable and behaves as expected under different conditions.
**Reflection:** This step showed how AI can be effectively used to generate meaningful tests when given clear requirements.
Automated testing improves confidence in the code and makes future changes safer.
Clear prompts helped the AI focus on real-world scenarios instead of only happy-path behavior.
During testing, some errors appeared because the AI suggested using the intervention/image package without clearly matching the package version. The generated code used an older API while the installed package was a newer version. This highlighted that AI may struggle with very recent package changes, making it important to verify versions and review official documentation.
