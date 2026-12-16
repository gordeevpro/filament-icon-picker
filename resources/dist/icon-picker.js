window.starterKitIconPicker = ({ state, key, current, tabs, labels }) => ({
    state,
    key,
    current,
    tabs,
    labels,
    open: false,
    tab: 'popular',
    search: '',
    items: [],
    total: 0,
    page: 1,
    hasMore: false,
    loading: false,
    request: 0,

    init() {
        this.$watch('state', (value) => this.syncCurrent(value))
    },

    get searching() {
        return this.search.trim() !== ''
    },

    get hint() {
        if (this.tab === 'popular') {
            return this.labels.hintPopular
        }

        return this.labels.hintSet
            .replace(':shown', this.formatNumber(this.items.length))
            .replace(':total', this.formatNumber(this.total))
    },

    get footer() {
        if (this.current) {
            return this.labels.current.replace(':label', this.current.label).replace(':id', this.current.id)
        }

        if (this.state) {
            return this.labels.currentMissing.replace(':id', this.state)
        }

        return this.labels.none
    },

    formatNumber(value) {
        return new Intl.NumberFormat(document.documentElement.lang || undefined).format(value)
    },

    toggle() {
        this.open ? this.close() : this.show()
    },

    show() {
        this.open = true

        if (this.items.length === 0) {
            this.reload()
        }

        this.$nextTick(() => this.$refs.search?.focus())
    },

    close() {
        this.open = false
        this.$nextTick(() => this.$refs.trigger?.focus())
    },

    selectTab(id) {
        if (this.tab === id) {
            return
        }

        this.tab = id
        this.reload()
    },

    async reload() {
        this.page = 1

        if (this.$refs.grid) {
            this.$refs.grid.scrollTop = 0
        }

        await this.fetchPage()
    },

    async fetchPage() {
        const request = ++this.request
        this.loading = true

        const result = await this.$wire.callSchemaComponentMethod(this.key, 'getIconsForJs', {
            tab: this.tab,
            search: this.search,
            page: this.page,
        })

        if (request !== this.request) {
            return
        }

        this.items = this.page === 1 ? (result?.items ?? []) : [...this.items, ...(result?.items ?? [])]
        this.total = result?.total ?? 0
        this.hasMore = result?.hasMore ?? false
        this.loading = false
    },

    async loadMore() {
        if (this.loading || ! this.hasMore) {
            return
        }

        this.page++
        await this.fetchPage()
    },

    onScroll(event) {
        const grid = event.target

        if (grid.scrollTop + grid.clientHeight >= grid.scrollHeight - 120) {
            this.loadMore()
        }
    },

    pick(item) {
        this.current = item
        this.state = item.id
        this.close()
    },

    clear() {
        this.current = null
        this.state = null
    },

    async syncCurrent(value) {
        if (! value) {
            this.current = null

            return
        }

        if (this.current?.id === value) {
            return
        }

        const known = this.items.find((item) => item.id === value)

        if (known) {
            this.current = known

            return
        }

        this.current = await this.$wire.callSchemaComponentMethod(this.key, 'describeIconForJs', { id: value })
    },
})
