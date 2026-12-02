tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        burgundy: {
                            DEFAULT: '#7B1E26',
                            dark: '#5E151B',
                            light: '#9A2B35',
                            soft: '#F8EDEE'
                        },
                        cream: {
                            DEFAULT: '#FAF6F0',
                            light: '#FFFDF9',
                            dark: '#F1E8DC'
                        },
                        forest: {
                            DEFAULT: '#2E5A36',
                            light: '#EBF3EC',
                            dark: '#1F3F25'
                        },
                        champagne: {
                            DEFAULT: '#C8A252',
                            light: '#DFC486',
                            dark: '#A68238'
                        }
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        serif: ['Playfair Display', 'serif'],
                        script: ['Dancing Script', 'cursive'],
                    },
                    boxShadow: {
                        'soft': '0 10px 30px -10px rgba(123, 30, 38, 0.08)',
                        'card': '0 4px 20px -2px rgba(45, 30, 20, 0.06)',
                        'gold': '0 8px 25px -5px rgba(200, 162, 82, 0.25)'
                    }
                }
            }
        }