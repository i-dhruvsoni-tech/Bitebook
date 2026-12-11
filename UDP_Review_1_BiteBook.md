# UDP Review 1 Project Documentation: BiteBook

---

## 1. Introduction

**BiteBook** is a full-stack, multilingual Indian culinary and smart grocery management web application built using **PHP 8+, MySQL (MariaDB), HTML5, CSS3, and Vanilla JavaScript** on the **XAMPP** stack. Designed with a focus on authentic Gujarati and Indian regional cuisine alongside global dishes, BiteBook bridges the gap between recipe discovery, kitchen inventory matching, weekly meal scheduling, and instant grocery procurement.

The application follows a **modular server-rendered + asynchronous AJAX architecture**:
- **Configuration & Persistence Layer (`config/db.php`)**: Establishes a secure PDO connection to the `bitbook` MySQL database with prepared statements (`PDO::ATTR_EMULATE_PREPARES => false`), dynamic `SITE_URL` resolution, and upload path management.
- **Core Business Logic & Localization (`includes/functions.php`, `includes/i18n.php`)**: Provides session-based authentication, role-based access control (`user` and `admin`), ingredient-matching algorithms (`findRecipesByIngredients`), multi-platform video URL parsing (`getVideoPlatformInfo` supporting YouTube, Instagram Reels, and Facebook Videos), and full trilingual localization (**English**, **Hindi**, and **Gujarati**).
- **Presentation & Interactive Client Layer (`*.php`, `assets/js/*.js`, `assets/css/style.css`)**: Combines responsive server-rendered PHP views with asynchronous `fetch()` calls to `ajax/*.php` endpoints, backed by `localStorage` fallback synchronization for guest users and seamless UI updates without full page reloads.

---

## 2. Existing System

In traditional and fragmented digital workflows, home cooks, students, and families rely on disconnected tools to manage daily cooking and grocery shopping:

1. **Scattered Recipe Sources**: Recipes are bookmarked across random YouTube videos, Instagram Reels, WhatsApp messages, or physical notebooks without standardized ingredient quantities, prep times, or nutritional breakdowns.
2. **Manual Ingredient Scaling**: Adjusting a recipe from 4 servings to 2 or 6 servings requires manual mental arithmetic, often leading to measurement errors.
3. **Disconnected Grocery Lists**: Users manually copy ingredients onto paper or generic notes apps, resulting in forgotten items, duplicate purchases, and wasted trips to the market.
4. **No Kitchen-Inventory Awareness**: Existing recipe blogs do not analyze what ingredients a user already has in their fridge or pantry, causing food waste when perishable vegetables go unused.
5. **Language Barriers**: Most culinary platforms operate only in English, creating friction for regional users who prefer cooking instructions, ingredient names, and video tutorials in **Hindi** or **Gujarati**.
6. **No Direct Ordering Integration**: After compiling a grocery list, users must switch to separate e-commerce apps and manually search for every single ingredient one by one.

---

## 3. Need for the New System

There is a clear need for a unified, intelligent culinary platform that consolidates recipe discovery, meal planning, pantry matching, and grocery ordering into one cohesive web application:

- **Unified End-to-End Workflow**: Users should be able to discover a recipe, watch a tutorial video in their preferred language, scale servings dynamically, add missing ingredients to a persistent grocery list in one click, and place a quick grocery order directly from the same platform.
- **Intelligent Pantry & AI Assistance**: By analyzing leftover ingredients via text or voice input (`ai-chef.php` and `fridge-matcher.php`), the system reduces food waste and answers the daily question *"What can I cook right now?"*.
- **Automated Weekly Planning**: An AI-assisted 7-day meal planner (`meal-planner.php`) eliminates daily decision fatigue by generating balanced Breakfast, Lunch, and Dinner schedules tailored to dietary preferences (Vegetarian, Pure Jain, or All Diets), family size, and spice tolerance.
- **Trilingual Accessibility**: Offering real-time UI, recipe title, ingredient unit, and video tutorial switching across **English (`en`)**, **Hindi (`hi`)**, and **Gujarati (`gu`)** makes the platform accessible to diverse household members.

---

## 4. Objective of the New System

The primary objectives of **BiteBook** are:

1. **Centralized Multilingual Recipe Repository**: To provide a structured, searchable, and categorized catalog of authentic Indian and global recipes with nutrition profiles, difficulty badges, ratings, comments, and embedded YouTube/Instagram/Facebook video tutorials synchronized to the user's selected language.
2. **Smart Kitchen & AI Recipe Matching**: To enable users to input available ingredients (via chips, text, or Web Speech API voice input) and receive ranked recipe recommendations with match percentages and missing-ingredient breakdowns.
3. **Interactive Cooking Experience**: To enhance kitchen usability through a dynamic **Servings Scaler**, interactive ingredient checklists, step-level **Countdown Timers**, and a fullscreen **Cook Mode** with text-to-speech narration and Screen Wake Lock support.
4. **Automated 7-Day Meal Planning & Shopping Sync**: To allow users to manually or automatically (via the **AI Weekly Planner**) schedule weekly meals and export all required ingredients into a persistent **Pantry & Grocery List** with one click.
5. **Direct Quick Grocery Checkout & Moderation**: To let users order remaining grocery list items directly with delivery details and payment selection (COD, UPI, Card), while giving administrators a dedicated dashboard (`admin/`) to moderate recipes and manage users.

---

## 5. Problem Definition

Home cooks and students frequently struggle with fragmented culinary workflows where recipe discovery, serving-size calculation, weekly meal planning, kitchen inventory tracking, and grocery purchasing exist in separate, incompatible silos—often restricted to a single language. Without an integrated system that connects available pantry ingredients to executable recipes, automates weekly meal schedules, and converts recipe ingredients into an actionable, purchasable grocery list, users experience unnecessary food waste, repetitive meal choices, manual calculation errors, and time-consuming grocery trips. **BiteBook** solves this problem by delivering a unified, trilingual PHP/MySQL web platform that integrates smart recipe discovery, interactive cooking tools, AI-driven weekly meal planning, and direct quick-commerce grocery checkout in a single interface.

---

## 6. Scope of the Project & Core Components

### Version 1 (V1) Scope
BiteBook V1 encompasses:
- **User & Admin Authentication**: Registration, login, profile management, and role-based admin access (`login.php`, `register.php`, `profile.php`, `admin/`).
- **Recipe Catalog & Creator Studio**: Browsing, filtering, searching (`recipes.php`, `categories.php`, `search.php`), viewing detailed recipes with embedded multilingual videos (`recipe.php`), and uploading user-created recipes with photos and YouTube/Instagram/Facebook links (`submit-recipe.php`).
- **AI Chef & Fridge Matcher**: Ingredient-based matching with multilingual aliases (`ai-chef.php`, `fridge-matcher.php`, `ajax/ai-chef.php`).
- **Weekly Meal Planner & AI Planner**: 7-day Breakfast/Lunch/Dinner scheduling with DB + `localStorage` sync and an AI questionnaire generator (`meal-planner.php`, `ajax/ai-planner.php`, `ajax/meal-plan.php`).
- **Pantry & Grocery List + Quick Buy Checkout**: Persistent grocery checklist, WhatsApp export, and direct checkout modal with COD/UPI/Card support (`shopping-list.php`, `ajax/shopping-list.php`, `ajax/quick-order.php`).

### Core Architectural Component Mapping (PHP / MySQL / JS)

| Component Layer | Implemented Files & Modules | Responsibilities in BiteBook |
| :--- | :--- | :--- |
| **Layout & Templating** | `includes/header.php`, `includes/footer.php`, `assets/css/style.css`, `assets/css/admin.css` | Shared responsive navigation bar, theme/palette switcher, language dropdown, mobile drawer, and consistent grid/card layouts across all pages. |
| **Catalog, Search & Filtering** | `index.php`, `recipes.php`, `categories.php`, `search.php` | Paginated recipe grids, category/difficulty/time filters, keyword search, and video/difficulty badge rendering. |
| **Rich Media & Interactive Detail** | `recipe.php`, `assets/js/recipe.js` | Responsive YouTube/Instagram/Facebook embeds, dynamic servings scaler, ingredient checkboxes, step countdown timers, fullscreen Cook Mode, ratings, likes, bookmarks, and reviews. |
| **Forms & Data Ingestion** | `submit-recipe.php`, `login.php`, `register.php`, `profile.php` | Multipart image upload (`uploadImage()`), dynamic ingredient/step row builders, input validation, password hashing (`password_hash`), and PDO prepared inserts. |
| **AJAX Services & State Sync** | `ajax/ai-chef.php`, `ajax/ai-planner.php`, `ajax/meal-plan.php`, `ajax/shopping-list.php`, `ajax/quick-order.php`, `ajax/toggle-like.php`, `ajax/toggle-save.php` | JSON REST-style endpoints handling asynchronous UI updates, `localStorage` + MySQL synchronization, AI meal generation, and grocery order persistence. |
| **Internationalization (i18n)** | `includes/i18n.php` | Session/cookie-persisted language switching (`en`, `hi`, `gu`), UI dictionary (`t()`), category translation (`tCategory()`), recipe title translation (`tRecipeTitle()`), and language-matched video URLs (`tRecipeVideo()`). |

---

## 7. Project Profile

| Attribute | Details |
| :--- | :--- |
| **Project Title** | **BiteBook** — Multilingual Digital Culinary Book, AI Meal Planner & Quick Grocery Platform |
| **Course / Level** | BCA Semester 5 (UDP Review 1) |
| **Project Type** | Full-Stack Dynamic Web Application |
| **Front-End** | HTML5, CSS3 (Custom Responsive Design System, Dark/Light & Palette Themes), Vanilla JavaScript (ES6+, `fetch()` API, `localStorage`, Web Speech API) |
| **Back-End** | PHP 8.x (Procedural + Modular Helper Architecture with PDO) |
| **Database** | MySQL / MariaDB 10.4 (`bitbook` database, InnoDB engine, `utf8mb4` charset) |
| **Web Server & Stack** | XAMPP (Apache HTTP Server + MariaDB + PHP) |
| **Media & Integrations** | YouTube No-Cookie Embeds, Instagram Reels Embeds, Facebook Video Plugin, WhatsApp Share API (`wa.me`), Mermaid-compatible documentation |
| **Development Tools** | VS Code / Antigravity IDE, Git & GitHub, phpMyAdmin, Brave / Chrome DevTools |

---

## 8. Assumptions and Constraints

### Assumptions
1. Users have an active internet connection to load external recipe images, embedded YouTube/Instagram/Facebook video tutorials, and WhatsApp sharing links.
2. Modern web browsers (Brave, Chrome, Edge, Firefox) are used with JavaScript and `localStorage` enabled for interactive features such as the Servings Scaler, Meal Planner, and Shopping List.
3. The XAMPP environment (Apache on port `80`/`8000` and MySQL on port `3306`) is running with the `bitbook` database imported.
4. For Quick Shopping checkout, item pricing and delivery ETA (`15–25 mins`) are simulated estimates for academic demonstration rather than connected to a live payment gateway.

### Constraints
1. **Local Server Environment**: The current V1 deployment runs on a local XAMPP server (`localhost`), requiring manual configuration for public cloud hosting.
2. **Simulated Payment Processing**: Quick Shopping supports Cash on Delivery (COD), UPI ID validation, and Card formatting (`**** **** **** 1234`), without real-money bank API processing.
3. **Browser Compatibility for Voice Features**: Voice input in `ai-chef.php` and spoken steps in `recipe.php` rely on the browser's Web Speech API (`SpeechRecognition` / `speechSynthesis`), which may vary across browsers.
4. **Uploaded Media Limit**: User-uploaded recipe images in `submit-recipe.php` are restricted to JPG, PNG, and WEBP formats up to a maximum size of `6 MB`.

---

## 9. Advantages and Limitations of the Proposed System

### Advantages
- **All-in-One Culinary Ecosystem**: Combines recipe discovery, video tutorials, AI ingredient matching, 7-day meal planning, grocery list management, and quick grocery ordering in one platform.
- **Seamless Guest & Authenticated Experience**: Guests can use the Meal Planner and Shopping List via `localStorage`, while logged-in users automatically sync their plans, lists, bookmarks, and orders to MySQL.
- **True Trilingual Support**: Supports **English**, **Hindi**, and **Gujarati** across UI labels, ingredient units, recipe titles, and embedded YouTube tutorials.
- **Zero-Refresh Interactivity**: Uses JSON AJAX endpoints (`ajax/*.php`) for likes, bookmarks, meal slots, shopping list checkboxes, and order placement.
- **Hands-Free Kitchen Usability**: Dynamic servings scaling, automatic timer detection in recipe steps, fullscreen Cook Mode, and Screen Wake Lock make cooking practical on any device.

### Limitations
- **Pre-Mapped Multilingual Video Catalog**: Built-in recipes have verified English, Hindi, and Gujarati video mappings, whereas newly user-submitted recipes store a single `video_url` provided by the author.
- **No Live Delivery Tracking / Payment Gateway**: The Quick Shopping module records confirmed orders in the `grocery_orders` table (`status = 'confirmed'`) without live GPS courier tracking or real Razorpay/Stripe settlement.
- **Rule-Based AI Matching**: The AI Chef and AI Weekly Planner use deterministic culinary alias dictionaries and tag/calorie heuristics rather than an external paid LLM API, ensuring fast offline-capable responses at the cost of open-ended generative flexibility.

---

## 10. Requirement Determination & Analysis

Requirement determination was carried out by analyzing common user pain points in home cooking and student meal management, and mapping each pain point to a concrete system module:

1. **Discovery & Navigation Analysis**: Users need fast filtering by cuisine category, difficulty (`Easy`, `Medium`, `Hard`), preparation time, and keywords (`recipes.php`, `categories.php`, `search.php`).
2. **Cooking Execution Analysis**: While cooking, users need scaled ingredient quantities (`assets/js/recipe.js`), step-by-step focus (Cook Mode), and timers parsed directly from step text (e.g., *"10 minutes"*).
3. **Inventory & Waste Reduction Analysis**: Users often search by available ingredients rather than dish names; therefore, `fridge-matcher.php` and `ai-chef.php` implement `findRecipesByIngredients()` with English, Hindi, and Gujarati synonym matching.
4. **Planning-to-Purchase Pipeline Analysis**: Planning meals for 7 days is only useful if the required ingredients flow directly into a shopping list (`meal-planner.js` → `ajax/shopping-list.php`) and can be checked off or ordered immediately (`ajax/quick-order.php`).
5. **Administration & Content Quality Analysis**: An admin portal (`admin/index.php`, `admin/recipes.php`, `admin/users.php`) is required to monitor platform KPIs, approve/reject/delete recipes, and manage user accounts.

---

## 11. Requirement Determination

### A. Functional Requirements

1. **User Management & Authentication**:
   - Users shall be able to register (`register.php`), log in (`login.php`), log out (`logout.php`), and view/manage their profile and saved/submitted recipes (`profile.php`).
   - Role-based access control shall restrict `admin/` pages to users with `role = 'admin'`.
2. **Recipe Browsing, Submission & Interaction**:
   - Users shall be able to browse featured and categorized recipes, filter by difficulty/time, and search by keyword.
   - Logged-in users shall be able to submit new recipes (`submit-recipe.php`) with an image upload/URL, optional YouTube/Instagram/Facebook video link, metrics, dynamic ingredients, and cooking steps.
   - Users shall be able to like (`ajax/toggle-like.php`), bookmark (`ajax/toggle-save.php`), rate (1–5 stars), and comment on recipes (`recipe.php`).
3. **AI Chef & Pantry Matching**:
   - Users shall be able to select pantry chips or enter/speak ingredients to receive matched recipes with match percentages and missing ingredients (`fridge-matcher.php`, `ai-chef.php`).
4. **Weekly Meal Planner & AI Planner**:
   - Users shall be able to assign, clear, and reset recipes across 21 weekly slots (Monday–Sunday × Breakfast, Lunch, Dinner) and auto-generate a full week's plan via the AI questionnaire (`meal-planner.php`, `ajax/ai-planner.php`).
   - Users shall be able to export all planned recipe ingredients to the Shopping List in one click.
5. **Pantry & Grocery List & Quick Shopping**:
   - Users shall be able to add custom items, toggle purchased status, delete items, clear the list, and share remaining items via WhatsApp (`shopping-list.php`).
   - Users shall be able to click **Quick Buy Now**, enter delivery details (Name, Phone, Address, City, Pincode, Note), select a payment method (COD, UPI, Card), and place an order stored in `grocery_orders` (`ajax/quick-order.php`).
6. **Multilingual Localization**:
   - Users shall be able to switch between English, Hindi, and Gujarati at any time via the header language switcher (`includes/i18n.php`).

### B. Non-Functional Requirements

1. **Security**: Passwords hashed using PHP `password_hash()`; all SQL queries executed via PDO prepared statements to prevent SQL injection; all output escaped with `htmlspecialchars()` (`e()`) to prevent XSS.
2. **Performance**: Lazy loading (`loading="lazy"`) on recipe card images, indexed database columns (`idx_status`, `idx_category`, `idx_user_orders`), and lightweight AJAX JSON responses for instant UI feedback.
3. **Usability & Responsiveness**: Mobile-first responsive CSS grids, dark/light mode toggle, multi-palette theme switcher, and accessible ARIA attributes on modals.
4. **Reliability & Data Persistence**: Dual persistence combining MySQL (`InnoDB` with `ON DELETE CASCADE` foreign keys) for logged-in users and `localStorage` for immediate client-side responsiveness.
5. **Compatibility**: Runs on standard XAMPP (PHP 8+, MariaDB 10.4+) and modern desktop/mobile browsers (Brave, Chrome, Edge, Firefox).

---

## 12. Targeted Users

1. **Home Cooks & Homemakers**:
   - Look for authentic regional recipes (e.g., Undhiyu, Khaman Dhokla, Methi Thepla, Dal Dhokli) with clear video tutorials in Hindi or Gujarati, and plan balanced weekly family meals.
2. **College Students & Working Professionals**:
   - Need quick (<30 min) recipes, want to cook using whatever limited ingredients are in their fridge (`fridge-matcher.php` / `ai-chef.php`), and prefer one-click Quick Shopping for missing groceries.
3. **Daily Grocery & Meal Planners**:
   - Want to organize 7-day Breakfast/Lunch/Dinner schedules, automatically compile a consolidated grocery list without missing items, and share or order groceries effortlessly.
4. **Culinary Creators & Food Bloggers**:
   - Use **Creator Studio** (`submit-recipe.php`) to publish their own dishes along with photos and YouTube/Instagram/Facebook video links so the community can rate, comment, and cook along.
5. **Platform Administrators**:
   - Monitor total recipes, pending submissions, user accounts, and view analytics through the Admin Portal (`admin/index.php`).

---

## 13. Use Case Diagram

```mermaid
flowchart LR
    Guest([Guest User])
    User([Registered User])
    Admin([Administrator])

    subgraph BiteBook System
        UC1(Browse & Search Recipes)
        UC2(Switch Language EN/HI/GU)
        UC3(Use AI Chef & Fridge Matcher)
        UC4(Register / Login)
        UC5(View Recipe & Cook Mode + Video)
        UC6(Like, Save, Rate & Comment)
        UC7(Submit Recipe with Video Link)
        UC8(Plan Weekly Meals / AI Planner)
        UC9(Manage Shopping List & Quick Buy)
        UC10(Approve/Reject Recipes & Manage Users)
    end

    Guest --> UC1
    Guest --> UC2
    Guest --> UC3
    Guest --> UC4
    Guest --> UC5
    Guest --> UC8
    Guest --> UC9

    User --> UC1
    User --> UC2
    User --> UC3
    User --> UC5
    User --> UC6
    User --> UC7
    User --> UC8
    User --> UC9

    Admin --> UC10
    Admin -.->|inherits| User
```

### Text Explanation
- **Guest User**: Can browse/search recipes, switch languages (`en`, `hi`, `gu`), use AI Chef / Fridge Matcher, watch recipe videos, use Cook Mode, and test the Meal Planner and Shopping List via `localStorage`, or register/log in.
- **Registered User**: Inherits all guest capabilities and gains persistent database synchronization for likes, bookmarks, ratings, comments, submitting new recipes (`submit-recipe.php`), saving weekly meal plans (`meal_plans`), syncing the shopping list (`shopping_list`), and tracking placed grocery orders (`grocery_orders`).
- **Administrator**: Accesses `admin/index.php`, `admin/recipes.php`, and `admin/users.php` to view platform KPIs, approve/reject/delete recipes, and manage user roles.

---

## 14. Class / Data Model Diagram

Because BiteBook is built on a relational **MySQL (InnoDB)** schema accessed via PHP PDO (`config/db.php`) and helper services (`includes/functions.php`, `includes/i18n.php`, `ajax/*.php`), the class diagram below models the actual database entities and core PHP service modules:

```mermaid
classDiagram
    class User {
        +int id
        +string name
        +string email
        +string password
        +string avatar
        +string bio
        +enum role
        +timestamp created_at
    }

    class Category {
        +int id
        +string name
        +string slug
        +string icon
        +string description
    }

    class Recipe {
        +int id
        +int user_id
        +int category_id
        +string title
        +string slug
        +string description
        +string image
        +string video_url
        +int prep_time
        +int cook_time
        +int servings
        +enum difficulty
        +int calories
        +json ingredients
        +json steps
        +string tags
        +enum status
        +int views
    }

    class Rating {
        +int id
        +int recipe_id
        +int user_id
        +int rating
    }

    class Comment {
        +int id
        +int recipe_id
        +int user_id
        +string comment
        +string image
    }

    class MealPlan {
        +int id
        +int user_id
        +enum day_of_week
        +enum meal_type
        +int recipe_id
    }

    class ShoppingListItem {
        +int id
        +int user_id
        +string ingredient
        +int recipe_id
        +bool is_checked
    }

    class GroceryOrder {
        +int id
        +string order_code
        +int user_id
        +string customer_name
        +string phone
        +string address
        +string city
        +string pincode
        +enum payment_method
        +json items
        +decimal subtotal
        +decimal delivery_fee
        +decimal total_amount
        +enum status
    }

    class BiteBookService {
        +getRecipeBySlug(pdo, slug)
        +findRecipesByIngredients(pdo, ingredients)
        +getVideoPlatformInfo(url)
        +uploadImage(file, prefix)
        +t(key)
        +tRecipeTitle(recipe)
        +tRecipeVideo(recipe)
    }

    User "1" --> "0..*" Recipe : submits
    Category "1" --> "0..*" Recipe : categorizes
    User "1" --> "0..*" Rating : gives
    Recipe "1" --> "0..*" Rating : receives
    User "1" --> "0..*" Comment : posts
    Recipe "1" --> "0..*" Comment : has
    User "1" --> "0..*" MealPlan : schedules
    Recipe "1" --> "0..*" MealPlan : assigned_to
    User "1" --> "0..*" ShoppingListItem : owns
    User "0..1" --> "0..*" GroceryOrder : places
```

---

## 15. Interaction Diagram

The sequence diagram below illustrates a user browsing recipes, opening a recipe detail view (with language-matched video), adding ingredients to the grocery list, and completing a Quick Buy checkout via the modal:

```mermaid
sequenceDiagram
    actor U as User (Browser)
    participant R as recipe.php & recipe.js
    participant SL as shopping-list.php & shopping-list.js
    participant API as ajax/shopping-list.php
    participant QO as ajax/quick-order.php
    participant DB as MySQL (bitbook)

    U->>R: Open recipe (e.g. /recipe.php?slug=...)
    R->>DB: Fetch recipe + ratings + comments
    DB-->>R: Recipe data + video_url
    R-->>U: Render recipe, scaled ingredients & language-matched video

    U->>R: Click "Add to Shopping List"
    R->>API: POST ?action=add_bulk (ingredients JSON)
    API->>DB: INSERT INTO shopping_list
    DB-->>API: Inserted IDs
    API-->>R: {success: true}
    R-->>U: Show toast notification

    U->>SL: Navigate to /shopping-list.php
    SL->>DB: SELECT * FROM shopping_list + grocery_orders
    DB-->>SL: Saved items & recent orders
    SL-->>U: Render translated grocery items & pending count

    U->>SL: Click "Quick Buy Now"
    SL-->>U: Open Quick Grocery Checkout Modal (Basket + Address + Payment)
    U->>SL: Fill Name, Phone, Address, Payment (COD/UPI/Card) & Submit
    SL->>QO: POST JSON order payload
    QO->>DB: INSERT INTO grocery_orders & UPDATE shopping_list (is_checked=1)
    DB-->>QO: Order saved
    QO-->>SL: {success: true, order: {order_code, total_amount, eta}}
    SL-->>U: Display Order Confirmation Receipt & update Recent Orders
```

---

## 16. Activity Diagram

The flowchart below depicts the complete user journey from launching BiteBook to cooking a recipe, planning meals, and completing grocery checkout:

```mermaid
flowchart TD
    Start([Launch BiteBook in Browser]) --> Home[View Homepage & Featured Recipes]
    Home --> Lang{Select Language?}
    Lang -->|EN / HI / GU| UpdateLang[Update Session & Cookie via i18n.php]
    UpdateLang --> Choice
    Lang -->|Keep Current| Choice

    Choice{Choose Action} -->|Browse / Search| Browse[recipes.php / categories.php]
    Choice -->|Have Leftovers?| AIChef[ai-chef.php / fridge-matcher.php]
    Choice -->|Plan Week| Planner[meal-planner.php]
    Choice -->|Share Recipe| Submit[submit-recipe.php]

    Browse --> Detail[Open recipe.php]
    AIChef --> Detail
    Detail --> Video[Watch Language-Synced Video Tutorial]
    Detail --> Cook[Launch Fullscreen Cook Mode & Timers]
    Detail --> AddIng[Click Add to Shopping List]

    Planner --> PlannerChoice{Manual or AI?}
    PlannerChoice -->|Manual| AssignSlot[Assign Dishes to 7-Day Slots]
    PlannerChoice -->|AI Weekly Planner| AIQuiz[Answer Diet, Goal, Family Size, Spice]
    AIQuiz --> GenPlan[ajax/ai-planner.php Generates 21-Slot Plan]
    AssignSlot --> ExportList[Export Planned Ingredients to Shopping List]
    GenPlan --> ExportList

    AddIng --> ShopList[Open shopping-list.php]
    ExportList --> ShopList
    ShopList --> ShopAction{Shopping Action}
    ShopAction -->|Check Off / WhatsApp| Done([Finish / Share List])
    ShopAction -->|Click Quick Buy Now| CheckoutModal[Open Quick Checkout Modal]
    CheckoutModal --> FillForm[Enter Name, Phone, Address & Payment COD/UPI/Card]
    FillForm --> PlaceOrder[POST ajax/quick-order.php]
    PlaceOrder --> Receipt[Show Order Receipt & Mark Items Purchased]
    Receipt --> Done
```
