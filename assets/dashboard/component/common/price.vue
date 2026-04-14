<template>
    <span>{{ currency}} {{formattedPrice}}</span>
</template>

<script>
  export default {
      props: ["price", "currency"],

      computed: {
          formattedPrice() {
              if (this.price) {
                return parseFloat(this.price).toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",")
              }

              return 0;
          }
      }
  }
</script>
