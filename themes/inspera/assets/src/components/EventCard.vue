<template>
  <div class="event-card -hidden">
    <!--div class="event-card-type">
      {{ category }}
    </!--div-->
    <div class="event-card-date">
      <time :datetime="startDay" class="h4 event-card-day">
        {{ startDay }}
      </time>
      <span class="h4 event-card-day" v-if="null != endDay">  -</span>
      <time :datetime="endDay" class="h4 event-card-day" v-if="endDay">
        {{ endDay }}
      </time>
      <span class="event-card-year">
        <i class="fa fa-calendar-alt"></i>
        <span>{{ year }}</span>
      </span><br>
      <span class="event-card-time">
        <i class="fa fa-clock"></i>
        <span>{{ time }}</span>
      </span>
    </div>

    <div class="event-card-info">
      <div class="event-card-thumb">
        <a :href="url">
          <picture class="img" v-if="thumbs && thumbs.desktop && thumbs.mobile">
            <!-- For Desktop: WebP -->
            <source
              media="(min-width: 768px)"
              type="image/webp"
              :srcset="`${thumbs.desktop['1x']?.webp} 1x, ${thumbs.desktop['2x']?.webp} 2x`">
            <!-- For Mobile: WebP -->
            <source
              media="(max-width: 767px)"
              type="image/webp"
              :srcset="`${thumbs.mobile['1x']?.webp } 1x, ${ thumbs.mobile['2x']?.webp } 2x`">
            <!-- Fallback for Desktop: JPEG -->
            <source
              media="(min-width: 768px)"
              type="image/jpeg"
              :srcset="`${thumbs.desktop['1x']?.jpg} 1x, ${thumbs.desktop['2x']?.jpg} 2x`">
            <!-- Fallback for Mobile: JPEG -->
            <source
              media="(max-width: 767px)"
              type="image/jpeg"
              :srcset="`${thumbs.mobile['1x']?.jpg} 1x, ${thumbs.mobile['2x']?.jpg} 2x`">
            <!-- Default fallback image -->
            <img class="img-fluid" loading="lazy" :alt="title" :src="thumbs.mobile['1x']?.jpg || thumbs.desktop['1x']?.webp || thumbs.mobile['1x']?.webp">
          </picture>
        </a>
      </div>
      <h3 class="h3">
        <a :href="url">
          {{ title }}
        </a>
      </h3>
      <small
        v-if="type"
        class="event-card-category mb-4"
        :style="`background-color: `+color"
      >
        {{ type }}
      </small>
      <span class="event-card-venue">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
          <path stroke="#000" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 21c3.5-3.6 7-6.824 7-10.8C19 6.224 15.866 3 12 3s-7 3.224-7 7.2 3.5 7.2 7 10.8Z"/><path stroke="#000" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 13a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z"/>
        </svg>
        {{ venue }}
      </span>
    </div>
  </div>
</template>

<script>
export default {
  props: {
    title: {
      type: String,
      required: true
    },
    url: {
      type: String,
      required: true
    },
    picture: {
      type: String,
      required: true
    },
    thumbs: {
      type: Object,
      required: true,
    },
    date: {
      type: Date,
      required: true
    },
    dateEnd: {
      type: Date,
      required: true
    },
    color: {
      type: String,
      required: false
    },
    type: {
      type: String,
      required: true
    },
    category: {
      type: String,
      required: true
    },
    venue: {
      type: String,
      required: false
    },
  },
  computed: {
    year() {
      return this.date.getFullYear()
    },
    time() {
      const hours = String(this.date.getHours()).padStart(2, '0')
      const minutes = String(this.date.getMinutes()).padStart(2, '0')
      return `${hours}:${minutes}`;
    },
    startDay() {
      const day = String(this.date.getDate()).padStart(2, '0')
      const month = String(this.date.getMonth() + 1).padStart(2, '0')
      return `${day}.${month}`
    },
    endDay() {
      if (this.isLastingEvent()) {
        return String(this.dateEnd.getDate()).padStart(2, '0') + '.' + String(this.dateEnd.getMonth() + 1).padStart(2, '0')
      }
      return null;
    }
  },
  methods: {
    isLastingEvent() {
      return (
        this.dateEnd.getFullYear() !== this.date.getFullYear() ||
        this.dateEnd.getMonth() !== this.date.getMonth() ||
        this.dateEnd.getDate() !== this.date.getDate()
      )
    }
  },
  mounted() {
    // console.log(this.dateEnd)
  }
};
</script>
