import { createApi, fetchBaseQuery } from '@reduxjs/toolkit/query/react';

const baseQuery = fetchBaseQuery({
  baseUrl: `${process.env.NEXT_PUBLIC_BASE_URL}api/`, 
  tagTypes: ['cartData'], 
  prepareHeaders: (headers, { getState }) => {
    const token = getState().auth.accessToken;
    if (token) {
      headers.set('authorization', `Bearer ${token}`);
    }
    return headers;
  },
});

export const apiSlice = createApi({
  reducerPath: 'api',
  baseQuery,
  tagTypes: ['cartData'],
  endpoints: (builder) => ({
    getCartData: builder.query({
      query: () => 'cart', 
      providesTags: ['cartData'], 
    }),
  }),
});

export const { useGetCartDataQuery } = apiSlice;
