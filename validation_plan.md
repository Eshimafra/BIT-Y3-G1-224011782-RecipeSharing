# FlavorShare Validation Plan

## 1. Environment Setup

1. Start Apache and MySQL from XAMPP.
2. Import `database.sql` in phpMyAdmin.
3. Confirm that `recipe_sharing` contains only:
   - `users`
   - `recipes`
   - `ratings`
   - `favourites`
4. Open `http://localhost/RecipeSharing/`.

## 2. Database Validation

| Test | Expected result |
|---|---|
| Import `database.sql` | Database and four tables are created successfully |
| Create a duplicate username | Database and application reject it |
| Create a duplicate email | Database and application reject it |
| Delete a user | Their recipes, ratings and favourites are deleted |
| Delete a recipe | Its ratings and favourites are deleted |
| Delete a rating | Rating count and average update |
| Save the same recipe twice | Duplicate favourite is prevented |
| Submit two ratings for one recipe | Existing rating is updated, not duplicated |

## 3. Authentication Tests

| Test | Expected result |
|---|---|
| Register with blank required fields | Validation error shown |
| Register with an invalid email | Validation error shown |
| Enter mismatched passwords | Registration is rejected |
| Enter a short password | Registration is rejected |
| Register a unique account | Account is created with the `user` role |
| Attempt public administrator registration | Not possible |
| Log in with valid user credentials | Redirected to the user dashboard |
| Log in with administrator credentials | Redirected to the administrator dashboard |
| Log in with invalid credentials | Meaningful error shown |
| Open a protected page while logged out | Redirected to the login page |
| Logout | Session removed and public access restored |
| View demo account details under login | Administrator and both demo user emails plus shared password are displayed |

Login and registration controls on public pages open accessible Bootstrap popup dialogs.

## 4. Public Page Tests

Test the homepage, explore page, recipe details, registration and login pages.

| Test | Expected result |
|---|---|
| Browse recipes while logged out | Public recipe content is visible |
| Search by recipe title | Matching recipes are returned |
| Search by ingredient | Matching recipes are returned |
| Sort by newest | Most recently added recipes appear first |
| Sort by highest rating | Highest-rated recipes appear first |
| Open the next pagination page | Correct recipes are shown |
| Open a missing recipe ID | Recipe not found response shown |

## 5. Recipe Management Tests

| Test | Expected result |
|---|---|
| Add a recipe without an image | Submission is rejected |
| Upload a valid JPEG, PNG or WebP image up to 5 MB | Image is saved and appears on recipe cards and details |
| Upload a non-image file or unsupported image format | Upload is rejected |
| Upload an image larger than 5 MB or 6000 × 6000 pixels | Upload is rejected with a validation message |
| Edit a recipe without selecting a new image | Existing image remains unchanged |
| Replace an image while editing | New image appears and old uploaded image is removed |
| Submit a recipe with blank fields | Validation error shown |
| Submit a valid recipe | Recipe is saved for the logged-in user |
| Open the new recipe | Full details are displayed |
| Edit an owned recipe | Changes are saved |
| Attempt to edit another user's recipe | Access denied |
| Delete an owned recipe | Recipe is removed |
| Attempt to delete another user's recipe | Access denied |
| View my recipes | Only owned recipes are listed |

## 6. Rating and Favourite Tests

| Test | Expected result |
|---|---|
| Submit a 1-star rating | Rating is accepted |
| Submit a 5-star rating | Rating is accepted |
| Submit an invalid star value | Rating is rejected |
| Submit a second rating | Existing rating and comment update |
| Try to rate an owned recipe | Rating is denied |
| Submit a comment with a rating | Comment appears on recipe details |
| Add a recipe to favourites | Favourite is saved immediately |
| Add the same favourite twice | Duplicate is prevented |
| Remove a favourite | Favourite is removed immediately |
| View My Favourites | Only current user's favourites are shown |

## 7. Dashboard Tests

### Normal User

Confirm the dashboard shows:
- Logged-in username
- Recipe count
- Favourite count
- Ratings received
- Recent recipes
- Working quick links

### Administrator

Confirm the dashboard shows:
- Total users
- Total recipes
- Total ratings
- Total favourites
- Recent recipes
- Recent registrations

## 8. Administrator Management Tests

| Test | Expected result |
|---|---|
| View all users | Complete user list is shown |
| Delete an inappropriate user | User and related content are removed |
| Search and view recipes | Matching recipe list is displayed |
| Delete an inappropriate recipe | Recipe and related records are removed |
| Delete an inappropriate rating or comment | Record is removed |
| Normal user opens admin pages | Access denied |

## 9. Security Tests

| Test | Expected result |
|---|---|
| Submit HTML or script text in a form | Text is escaped and not executed |
| Submit SQL syntax in search or form fields | No SQL injection occurs |
| Submit a protected form without a CSRF token | Request is rejected |
| Submit a protected form with a mismatched CSRF token | Request is rejected |
| Modify submitted user or role values | Protected values remain server-controlled |
| Attempt direct access by a non-owner | Editing and deletion remain denied |
| Inspect session cookies | Cookies use HttpOnly and SameSite settings |

## 10. Responsive and Browser Testing

Test with desktop, tablet and mobile viewport sizes.

Confirm:
- Navigation collapses correctly
- Tables can be read or scrolled
- Cards use one or more suitable columns
- Forms remain usable
- Buttons and text do not overlap
- Bootstrap and custom styles load correctly

Recommended browsers:
- Chrome
- Edge
- Firefox

## 11. Regression Checklist

Before delivery, confirm:
- PHP files pass syntax validation
- Public pages return HTTP 200
- Login and logout work
- Registration creates a valid user
- Recipes can be added, viewed, edited and deleted
- Ratings can be submitted or updated
- Favourites can be added and removed
- Administrator restrictions remain effective
- Database contains exactly four tables
