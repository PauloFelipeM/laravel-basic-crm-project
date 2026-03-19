# Setup

```bash
cp .env.example .env
docker compose up -d
docker compose exec app php artisan key:generate
docker compose exec app php artisan migrate --seed
```

The API will be available at `http://localhost:8000/api`.

---

## Part 1

### 1. What performance problem exists in this code?

This is a classic N+1 query problem. The code runs one query to fetch all leads, and then runs an additional query for every single lead to fetch its assigned user. If there are 100 leads, this executes 1 query for leads and 100 for users.

Additionally, the code uses `DB::table()` raw query builder instead of the model.

### 2. How would you fix it in Laravel?

Use models with `with()` method. This replaces N+1 queries with just 2 queries total:

```php
class LeadController extends Controller
{
    public function index()
    {
        $leads = Lead::with('assignedUser')->get();
        return LeadResource::collection($leads);
    }
}
```

### 3. If the table grows to 1M leads, what database changes would you consider?

- Pagination: Never return 1M rows at once. Use `Lead::with('assignedUser')->paginate(50)`.
- Index: Add indexes on frequently queried columns
- Cache: For data that doesn't change frequently, cache the response.

---

## Part 2

### Indexes

- lead_id: for fetching all notes for a specific lead
- user_id: for fetching all notes by a specific user
- (lead_id, created_at): composite index for efficiently querying the latest note per lead

### Laravel Migration

```php
Schema::create('lead_notes', function (Blueprint $table) {
    $table->id();
    $table->foreignId('lead_id')->index()->constrained('leads')->cascadeOnDelete();
    $table->foreignId('user_id')->index()->constrained('users')->cascadeOnDelete();
    $table->text('note');
    
    $table->timestamps();
    $table->softDeletes();

    $table->index(['lead_id', 'created_at']);
});
```

### How would you query the latest note for each lead efficiently?

Using Eloquent's `latestOfMany()` relationship:

```php
public function latestNote(): HasOne
{
    return $this->hasOne(LeadNote::class)->latestOfMany();
}
$leads = Lead::with('latestNote')->get();
```
---

## Part 3

### Endpoint

### Architecture

The implementation follows a my favorite pattern:

Controller: Handles HTTP
Request: Validate inputs
Resource: Formats the JSON response
Service: Business logic
Repository: Database layer

## Part 4 — Engineering Thinking

### If this CRM grows to 50 sales reps and 500k leads, what would you improve next?

1. Pagination on all list endpoints. No endpoint should return unbounded results.

2. Query optimization: add composite indexes for common filters.

3. Search: Integrate a search engine like ElasticSearch.

4. Cache: cache dashboard metrics, lead counts by status, and frequently accessed lead data in Redis.

5. Queue heavy operations: bulk imports and email notifications should be pushed to background jobs using Laravel Queues.

6. API rate limiting: protect the API with throttling middleware per user.

7. Policy: implement laravel policies.

### Where could AI automation help this CRM?

1. N8N can be a good fit for CRM automation.

2. Lead scoring: automatically rank leads based on engagement signals (note frequency, response times, deal size) to help reps prioritize their pipeline.

3. Note summarization: when a lead has 20+ notes, use an LLM to generate a one-paragraph summary so a new rep can quickly get context without reading everything.

4. Email drafting: given the conversation history in notes, generate draft follow-up emails tailored to the lead's interests and previous discussions.

---

## Project Structure that I really like to use on my projects:

```
app/
├── Http/
│   ├── Controllers/Api/
│   │   ├── LeadController.php        # Lists leads with eager-loaded users
│   │   └── LeadNoteController.php    # Creates notes for a lead
│   ├── Requests/
│   │   └── StoreLeadNoteRequest.php  # Validates note input
│   └── Resources/
│       ├── LeadResource.php          # Formats lead JSON
│       └── LeadNoteResource.php      # Formats note JSON
├── Models/
│   ├── Lead.php
│   ├── LeadNote.php
│   └── User.php
├── Repositories/
│   ├── LeadRepository.php            # Lead database queries
│   └── LeadNoteRepository.php        # Note database queries
└── Services/
    └── LeadNoteService.php           # Note creation business logic
```
