import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Head, Link } from '@inertiajs/react';
import createDOMPurify from 'dompurify'
import {
    Card,
    CardBody,
    CardFooter,
  } from "@material-tailwind/react"

const DOMPurify = createDOMPurify(window)
export default function BlogDetial ({post, suggestedPosts}) {


    return (
        <AuthenticatedLayout>
            <Head title="Blog-detail"/>
            <div>

            </div>
            <div className='flex justify-center mt-16'>
                <div className='container' key={post.id}>
                        <h1 className='font-bold text-2xl'>{post.title}</h1>
                        <br/>
                        { <div className='text-xl' dangerouslySetInnerHTML={{ __html: DOMPurify.sanitize(post.content) }} /> }
                </div>
            </div>
            <div className='mt-10'>
                <span className='ml-[190px] font-bold text-xl'>Recommend</span>
            </div>
            <div className="flex justify-center ">

                <div className="grid grid-cols-1 sm:grid-flow-col-2 md:grid-cols-2 xl:grid-cols-4 lg:grid-cols-2 gap-x-20  container" >
                { suggestedPosts.map( item => (
                    <Card className="mt-6 w-96 shadow-md rounded overflow-hidden transition-transform duration-300 hover:scale-105 cursor-pointer" key={item.id}>
                        <CardBody>
                            {<h5 variant="h5" color="blue-gray" className="mb-2 font-bold" dangerouslySetInnerHTML={{ __html: DOMPurify.sanitize(item.title.slice(0,30)) }} />}
                            <div className=' flex'>
                                {<p dangerouslySetInnerHTML={{ __html: DOMPurify.sanitize(item.content.slice(0,30)) }} />}...
                            </div>
                        </CardBody>
                        <CardFooter className="pt-0 ">
                            <Link className='text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 dark:bg-blue-600 dark:hover:bg-blue-700 focus:outline-none dark:focus:ring-blue-800' href={`/blog/posts-detail/${item.id}`}>Read More</Link>
                        </CardFooter>
                    </Card>
                ))}
                </div>
            </div>
        </AuthenticatedLayout>
    );
}
