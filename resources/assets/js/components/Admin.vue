<template>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">{{ title }}</div>

                    <div class="card-body">
                        <ol>
                            <li v-for="total in totals">
                                {{ total.name }} {{ total.count }}
                            </li>
                        </ol>

                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
    export default {
        mounted() {
            console.log('Component mounted.')
        },
        data() {
            return {
                title: 'This is the Dashboard',
                totals: [
                  { name: 'Products', count: 2 },
                  { name: 'Categories', count: 5 },
                  { name: 'Users', count: 3  }
                ]
            };
        }
    }
</script>
