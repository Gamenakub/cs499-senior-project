<script lang="ts">

  let authors = $state<string[]>([])
  let authorInput = $state('')
  let searchQuery = $state('')

  function addAuthor() {
    const value = authorInput.trim()

    if (value && !authors.includes(value)) {
      authors.push(value)
    }

    authorInput = ''
  }

  function removeAuthor(author: string) {
    const index = authors.indexOf(author)

    if (index !== -1) {
      authors.splice(index, 1)
    }
  }

</script>


<div class="flex h-screen">

  <!-- SEARCHBAR -->

  <aside class="w-96 bg-white border-r border-slate-200 flex flex-col">

    <div class="flex-1 overflow-y-auto p-8 space-y-6">

      <h2 class="text-xl font-semibold">
        Advanced Search
      </h2>


      <!-- SEARCH -->

      <div>

        <label class="block text-xs font-semibold uppercase text-slate-500 mb-2">
          Search
        </label>

        <input
          class="w-full px-3 py-2 border rounded-lg text-sm"
          placeholder="Search keywords..."
          bind:value={searchQuery}
        />

      </div>


      <!-- AUTHORS -->

      <div>

        <label class="block text-xs font-semibold uppercase text-slate-500 mb-2">
          Author
        </label>


        {#if authors.length}

          <div class="flex flex-wrap gap-2 mb-2">

            {#each authors as author}

              <span class="px-3 py-1 rounded-full bg-slate-100 text-slate-600 text-xs border flex items-center gap-1">

                {author}

                <button on:click={() => removeAuthor(author)}>
                  ×
                </button>

              </span>

            {/each}

          </div>

        {/if}


        <input
          class="w-full px-3 py-2 border rounded-lg text-sm"
          placeholder="Press enter to add author"
          bind:value={authorInput}
          on:keydown={(e) =>
            e.key === 'Enter' && (e.preventDefault(), addAuthor())
          }
        />

      </div>


      <!-- YEAR -->

      <div>

        <label class="block text-xs font-semibold uppercase text-slate-500 mb-2">
          Year Range
        </label>

        <div class="grid grid-cols-2 gap-2">

          <select class="border px-3 py-2 rounded-lg text-sm">
            <option>From</option>
          </select>

          <select class="border px-3 py-2 rounded-lg text-sm">
            <option>To</option>
          </select>

        </div>

      </div>


      <!-- JOURNAL -->

      <div>

        <label class="block text-xs font-semibold uppercase text-slate-500 mb-2">
          Journal
        </label>

        <select class="w-full border px-3 py-2 rounded-lg text-sm">
          <option>All Journals</option>
        </select>

      </div>


      <!-- ISSUE -->

      <div>

        <label class="block text-xs font-semibold uppercase text-slate-500 mb-2">
          Issue
        </label>

        <select class="w-full border px-3 py-2 rounded-lg text-sm">
          <option>All Issues</option>
        </select>

      </div>

    </div>


    <!-- SEARCH BUTTON -->

    <div class="p-6 border-t">

      <button class="w-full bg-blue-600 text-white py-3 rounded-xl font-semibold">
        Search Articles
      </button>

    </div>

  </aside>



  <!-- RESULTS -->

  <main class="flex-1 overflow-y-auto p-12 bg-slate-50">

    <slot />

  </main>

</div>