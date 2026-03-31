---
name: livewire-zero-requests
description: "Apply this skill whenever writing or reviewing Livewire 4 components. Goal: reduce server HTTP requests to near zero by defaulting to Alpine.js and the #[Js] attribute for all UI-only interactions. Only use Livewire server actions when a database query or server-side logic is genuinely required. Trigger this skill whenever you create or modify any Livewire component, blade template, or wire: directive."
license: MIT
metadata:
  author: project
---

# Livewire 4 — Zero Server Request Rules

## Core Principle

> **The server should only be contacted when you need a database or server-side computation. Everything else must run client-side.**

Every time you write a Livewire component, ask yourself:
- Does this interaction need the **database**? → Livewire action allowed.
- Does this interaction need **server-side logic** (file I/O, mail, queue)? → Livewire action allowed.
- Is this **purely UI** (toggle, show/hide, counter, tab, animation)? → Alpine.js / `#[Js]` only. No `wire:` action.

---

## Rule 1: Default to Alpine.js for All UI Interactions

**NEVER use `wire:click` or `wire:model` for interactions that have no database dependency.**

### ✅ CORRECT — Pure Alpine, zero server requests

```blade
{{-- Toggle modal --}}
<div x-data="{ open: false }">
    <button @click="open = true">Open</button>
    <div x-show="open" x-transition @click.away="open = false">
        <slot />
    </div>
</div>

{{-- Tabs --}}
<div x-data="{ tab: 'overview' }">
    <button @click="tab = 'overview'" :class="tab === 'overview' ? 'active' : ''">Overview</button>
    <button @click="tab = 'settings'"  :class="tab === 'settings'  ? 'active' : ''">Settings</button>
    <div x-show="tab === 'overview'">...</div>
    <div x-show="tab === 'settings'">...</div>
</div>

{{-- Accordion --}}
<div x-data="{ active: null }">
    <div @click="active = active === 1 ? null : 1">
        <span>Question 1</span>
        <div x-show="active === 1">Answer here</div>
    </div>
</div>

{{-- Character counter --}}
<div x-data="{ text: '' }">
    <textarea x-model="text" maxlength="200"></textarea>
    <span x-text="200 - text.length"></span> characters left
</div>

{{-- Copy to clipboard --}}
<button @click="navigator.clipboard.writeText('{{ $code }}'); copied = true" x-data="{ copied: false }">
    <span x-text="copied ? 'Copied!' : 'Copy'"></span>
</button>
```

### ❌ WRONG — Unnecessary server request

```blade
{{-- NEVER do this for UI-only toggling --}}
<button wire:click="toggleModal">Open</button>
<button wire:click="setTab('overview')">Overview</button>
```

---

## Rule 2: Use `#[Js]` for Client-Side State Mutations

The `#[Js]` PHP attribute compiles a method to run **entirely in the browser** — zero network request.

### When to use `#[Js]`
- Incrementing / decrementing counters
- Toggling boolean flags that are also Livewire properties
- Simple calculations that update the UI

### ✅ CORRECT

```php
use Livewire\Attributes\Js;

class CartItem extends Component
{
    public int $quantity = 1;
    public float $price = 0;

    // Runs in browser JS — no server request
    #[Js]
    public function increment(): void
    {
        $this->quantity++;
    }

    // Runs in browser JS — no server request
    #[Js]
    public function decrement(): void
    {
        if ($this->quantity > 1) {
            $this->quantity--;
        }
    }

    // This DOES go to server — it saves to DB
    public function addToCart(): void
    {
        Cart::add($this->productId, $this->quantity);
        $this->dispatch('cart-updated');
    }
}
```

```blade
<button wire:click="decrement">-</button>
<span wire:text="quantity"></span>  {{-- Updates instantly, no request --}}
<button wire:click="increment">+</button>
<button wire:click="addToCart">Add to Cart</button>  {{-- Only this hits server --}}
```

---

## Rule 3: Use `wire:model` Deferred (Default in v4) — Never `.live` Unless Necessary

In Livewire 4, `wire:model` is **deferred by default**. It batches changes and only syncs when an action is triggered. **Never add `.live` unless you have a specific requirement.**

### Decision tree for `wire:model`

| Use case | Directive |
|---|---|
| Form fields (name, email, etc.) | `wire:model` (deferred, default) — no server request until submit |
| Search-as-you-type (needs DB) | `wire:model.live.debounce.500ms` |
| Validate on blur only | `wire:model.lazy` |
| Pure UI state (no server needed) | Do NOT use `wire:model` — use `x-model` instead |

### ✅ CORRECT

```blade
{{-- Deferred: zero requests while typing, one request on submit --}}
<input wire:model="name" type="text">
<input wire:model="email" type="email">
<button wire:click="save">Save</button>

{{-- Search: debounced to avoid per-keystroke network spam --}}
<input wire:model.live.debounce.500ms="search" type="text">

{{-- Client-only: x-model stays in Alpine, never touches Livewire --}}
<input x-model="localFilter" type="text">
```

### ❌ WRONG

```blade
{{-- Every single keystroke fires a server request --}}
<input wire:model.live="name">
```

---

## Rule 4: Use `$wire` to Read/Write Livewire State from Alpine

`$wire` lets Alpine directly access and mutate Livewire properties **without triggering a full server render**.

### Reading properties

```blade
<div x-data>
    {{-- Reads Livewire property instantly from JS snapshot --}}
    Total: <span x-text="$wire.total"></span>
    Status: <span x-text="$wire.status"></span>
</div>
```

### Mutating properties (deferred — no immediate server call)

```blade
<div x-data>
    {{-- Sets Livewire property locally. Syncs on next action. --}}
    <button @click="$wire.status = 'active'">Activate</button>
    <button @click="$wire.selectedId = 42">Select</button>
</div>
```

### Calling actions from Alpine (use sparingly — this DOES hit server)

```blade
<div x-data>
    {{-- Only call $wire.action() when you genuinely need server --}}
    <button @click="$wire.saveToDatabase()">Save</button>

    {{-- Use return value in JS --}}
    <button @click="
        let result = await $wire.fetchStats();
        alert('Total: ' + result.total);
    ">Get Stats</button>
</div>
```

---

## Rule 5: Use Islands (`@island`) to Isolate Re-Renders

When a Livewire component has multiple sections, wrap independent sections in `@island` so only the changed region re-renders, not the whole component.

```blade
<div>
    {{-- Static header: never re-renders --}}
    <h1>{{ $title }}</h1>

    @island(name: 'search')
        <input wire:model.live.debounce.300ms="query">
    @endisland

    @island(name: 'results')
        @foreach($items as $item)
            <div wire:key="{{ $item->id }}">{{ $item->name }}</div>
        @endforeach
    @endisland

    @island(name: 'pagination')
        {{ $items->links() }}
    @endisland
</div>
```

> Without islands, every action re-renders the entire component. With islands, only the affected region updates.

---

## Rule 6: Use `wire:show` Instead of `@if` for Conditional Rendering

`@if` re-renders the component's DOM on every state change. `wire:show` just applies `display: none` in CSS — zero re-render.

```blade
{{-- ❌ WRONG: Re-renders DOM on every toggle --}}
@if($showPanel)
    <div>Panel content</div>
@endif

{{-- ✅ CORRECT: CSS-only toggle, no morphing/re-render --}}
<div wire:show="showPanel">Panel content</div>

{{-- ✅ BEST if state is local: fully client-side --}}
<div x-show="localFlag">Panel content</div>
```

**Rule of thumb:**
- `@if` → only for content that is **expensive to render** and **rarely shown**
- `wire:show` → for Livewire-controlled visibility
- `x-show` → for Alpine-controlled visibility (preferred when no server state needed)

---

## Rule 7: Use `wire:ignore` to Hand Off DOM to Alpine/JS

If a region is controlled by Alpine.js or a third-party JS library, add `wire:ignore` to prevent Livewire from touching it during morphing.

```blade
{{-- Livewire will never re-morph this section --}}
<div wire:ignore>
    <div x-data="richEditor()" x-init="init()">
        <div id="editor"></div>
    </div>
</div>

{{-- Chart controlled by Chart.js --}}
<div wire:ignore>
    <canvas id="sales-chart"></canvas>
</div>
```

---

## Rule 8: Lazy-Load Heavy Components

Never block the initial page render with heavy components. Use `#[Lazy]` with a placeholder.

```php
#[Lazy]
class AnalyticsDashboard extends Component
{
    public function render(): View
    {
        return view('livewire.analytics-dashboard');
    }
}
```

```blade
{{-- Inside the component's view --}}
@placeholder
    <div class="animate-pulse space-y-4">
        <div class="h-8 bg-gray-200 rounded"></div>
        <div class="h-32 bg-gray-200 rounded"></div>
    </div>
@endplaceholder

{{-- The actual template --}}
<div>...</div>
```

```blade
{{-- In parent view: load only after initial paint --}}
<livewire:analytics-dashboard lazy />
```

---

## Rule 9: Use `#[Async]` for Fire-and-Forget (Parallel, Non-Blocking)

For server actions that don't need to update the UI immediately (logging, analytics, webhooks), use `#[Async]` so they run in parallel and don't block Livewire's response.

```php
#[Async]
public function logPageView(): void
{
    ActivityLog::record('page_viewed', auth()->id());
}

#[Async]
public function syncToExternalApi(): void
{
    ExternalApiService::sync($this->record);
}
```

```blade
<div wire:init="logPageView">
    ...page content...
</div>
<button wire:click="syncToExternalApi">Sync</button>
```

> **Do NOT** use `#[Async]` for actions that mutate properties displayed in the UI — race conditions will cause incorrect renders.

---

## Rule 10: Break Up Large Components into Focused Nested Components

A large "god component" re-renders everything on every action. Small, focused components limit the scope of each re-render.

### ✅ CORRECT — Focused components

```blade
{{-- Each child only re-renders when its own state changes --}}
<div>
    <livewire:product-filters />   {{-- filter state isolated here --}}
    <livewire:product-grid />      {{-- grid re-renders only for grid actions --}}
    <livewire:cart-summary />      {{-- cart re-renders only for cart actions --}}
</div>
```

### ❌ WRONG — Single component doing everything

```php
class ProductPage extends Component
{
    // Everything in one component — any action re-renders ALL of this
    public $filters, $products, $cart, $user, $promotions;
}
```

---

## Quick Decision Guide for Every Line of Code

When writing any interactive element, follow this decision tree:

```
Is this interaction UI-only (toggle, tab, show/hide, animation)?
    YES → Use x-data / x-show / x-model (Alpine). Zero server.
    NO  ↓

Does it read/write a Livewire property from Alpine?
    YES → Use $wire.property (no request) or $wire.action() (request).
    NO  ↓

Does it mutate simple client-side state in a Livewire property?
    YES → Use #[Js] attribute on the PHP method. No network request.
    NO  ↓

Is it a form field?
    YES → Use wire:model (deferred default). Only one request on submit.
    NO  ↓

Does it need a database query or server computation?
    YES → Use wire:click / wire:submit. This is correct to hit the server.
    NO  → Reconsider. Can Alpine handle it instead?
```

---

## Summary Table

| Pattern | Server Request? | When to Use |
|---|---|---|
| `x-data` + `x-show` + `@click` | ❌ Never | All pure UI interactions |
| `#[Js]` method | ❌ Never | Client-side state mutation |
| `$wire.property` (read/write) | ❌ Never | Reading/writing Livewire state from Alpine |
| `wire:model` (default/deferred) | ⏳ On next action | Form inputs with server validation |
| `wire:model.lazy` | ⏳ On blur | Form inputs, validate on blur |
| `@entangle` | ⏳ Deferred | Rarely — bidirectional sync |
| `wire:show` | ❌ Never | Livewire-state-gated visibility (CSS only) |
| `wire:ignore` | ❌ Never | DOM sections owned by Alpine/third-party JS |
| `@island` | ✅ Surgical | Isolate re-render to a sub-region |
| `#[Lazy]` | ✅ Deferred | Heavy components not needed immediately |
| `wire:model.live.debounce` | ✅ Debounced | Search-as-you-type (DB required) |
| `wire:click` / `wire:submit` | ✅ Always | Only when DB/server logic is required |
| `#[Async]` | ✅ Parallel | Fire-and-forget (logs, webhooks, sync) |

---

## Anti-Patterns to Reject Immediately

The AI agent MUST flag and fix the following patterns:

| Anti-Pattern | Why It's Wrong | Fix |
|---|---|---|
| `wire:click="toggleModal"` | Hits server to toggle UI | Replace with `x-data` + `@click` |
| `wire:click="setTab('x')"` | Hits server to change tab | Replace with Alpine `x-data` |
| `wire:model.live="name"` on a simple text field | Server request per keystroke with no search/filter purpose | Remove `.live` |
| `@if($showPanel)` for toggling | Re-renders DOM on each toggle | Replace with `wire:show` or `x-show` |
| `wire:poll` without `#[Isolate]` | Polling re-renders entire component | Add `#[Isolate]` or convert to Alpine polling |
| No `wire:key` in `@foreach` | Morph engine may re-render all children | Always add `wire:key="{{ $item->id }}"` |
| No `wire:ignore` on third-party JS | Livewire morphing destroys third-party widget | Wrap in `wire:ignore` |
| Storing Eloquent models in public properties | Large payloads on every request | Store IDs only, re-query via `#[Computed]` |

---

## References

- [Livewire 4 Alpine Docs](https://livewire.laravel.com/docs/4.x/alpine)
- [Livewire 4 Islands Docs](https://livewire.laravel.com/docs/4.x/islands)
- [Livewire 4 JavaScript Docs](https://livewire.laravel.com/docs/4.x/javascript)
- [Livewire 4 `#[Js]` Attribute](https://livewire.laravel.com/docs/4.x/attribute-js)
- [Livewire 4 `#[Async]` Attribute](https://livewire.laravel.com/docs/4.x/attribute-async)
- [Livewire 4 `#[Lazy]` Attribute](https://livewire.laravel.com/docs/4.x/attribute-lazy)
