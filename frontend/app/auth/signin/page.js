"use client"; // Ensures this file is a Client Component

import React from "react";
import PageTitleArea from "@/components/Common/PageTitleArea";
import dynamic from "next/dynamic";

// Dynamically import the SignIn component to avoid SSR issues
const SignIn = dynamic(() => import("@/components/Containers/SignIn"), {
  ssr: false, // Disable SSR for this component
});

function Page() {
  return (
    <>
      <PageTitleArea
        title="Signin"
        breadcrumb={[
          { name: "home", path: "/" },
          { name: "Signin", path: "/auth/signin" },
        ]}
      />
      <div className="w-full py-[60px]">
        <div className="theme-container mx-auto">
          <div className="w-full lg:px-[183px]">
            <SignIn />
          </div>
        </div>
      </div>
    </>
  );
}

export default Page;
